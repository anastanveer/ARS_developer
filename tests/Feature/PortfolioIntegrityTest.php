<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use Database\Seeders\PortfolioCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Guards the portfolio against the two faults that got the site rejected from
 * AdSense, and against the one the first attempt at fixing it introduced.
 *
 * The catalogue named major brands as clients. Removing them from a list whose
 * screenshots were addressed by array position then handed every surviving project
 * the previous entry's screenshot, so Kylie Cosmetics' homepage rendered under
 * another client's name — a worse version of the claim being removed. Screenshots
 * are now bound to the URL, and these tests fail if either fault returns.
 */
class PortfolioIntegrityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Companies with their own in-house teams, links that are not projects, and
     * work withdrawn at the owner's request. Different reasons, same requirement:
     * none of it may appear in the catalogue.
     */
    private const UNSUPPORTABLE = [
        'kyliecosmetics.com',
        'gymshark.com',
        'colourpop.com',
        'allbirds.com',
        'loxclubapp.com',
        'butter.us',
        'adaline.ai',
        'canva.com/design',
        'utm_source=chatgpt.com',
        'wixsite.com',
        'webflow.io',
        '4proptrader.com',
        'traivend.com',
    ];

    private function seedCatalogue(): void
    {
        $this->seed(PortfolioCatalogSeeder::class);
    }

    public function test_catalogue_claims_no_client_it_cannot_support(): void
    {
        $this->seedCatalogue();

        foreach (Portfolio::all() as $portfolio) {
            $haystack = strtolower($portfolio->project_url . ' ' . $portfolio->client_name);

            foreach (self::UNSUPPORTABLE as $needle) {
                $this->assertStringNotContainsString(
                    $needle,
                    $haystack,
                    "Portfolio entry {$portfolio->slug} claims {$needle}."
                );
            }
        }
    }

    public function test_every_screenshot_exists_on_disk(): void
    {
        $this->seedCatalogue();

        foreach (Portfolio::all() as $portfolio) {
            $this->assertFileExists(
                public_path($portfolio->image_path),
                "Portfolio entry {$portfolio->slug} points at a missing screenshot."
            );
        }
    }

    public function test_removed_brand_screenshots_are_not_shipped(): void
    {
        // These files are the brand homepages. If they come back, the next removal
        // from the middle of a list can silently republish them under a new name.
        foreach ([
            'assets/Portfolio/Shopify/1.avif',
            'assets/Portfolio/Shopify/2.avif',
            'assets/Portfolio/Shopify/3.avif',
            'assets/Portfolio/Shopify/7.avif',
            'assets/Portfolio/Custom/3.avif',
            // Withdrawn at the owner's request. Traivend's screenshot also sat
            // under a title that did not name it, so the files are the check.
            'assets/Portfolio/Custom/5.avif',
            'assets/Portfolio/Custom/6.avif',
            'assets/Portfolio/Crm/continentdispo/crm-main.avif',
        ] as $path) {
            $this->assertFileDoesNotExist(public_path($path), "{$path} is still shipped.");
        }
    }

    public function test_detail_pages_are_not_indexed(): void
    {
        $this->seedCatalogue();
        $portfolio = Portfolio::query()->firstOrFail();

        $this->get('/portfolio-details/' . $portfolio->slug)
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, follow')
            ->assertSee('name="robots" content="noindex, follow"', false);
    }

    public function test_middleware_keeps_a_controllers_stricter_nofollow_policy(): void
    {
        $request = \Illuminate\Http\Request::create('http://localhost/controlled-page');
        $response = (new \App\Http\Middleware\ForcePrimaryDomain())->handle(
            $request,
            fn () => response('<html><head></head><body>Controlled page</body></html>')
                ->header('X-Robots-Tag', 'noindex, nofollow')
        );

        $this->assertSame('noindex, nofollow', $response->headers->get('X-Robots-Tag'));
    }

    public function test_detail_pages_do_not_load_adsense(): void
    {
        $this->seedCatalogue();
        $portfolio = Portfolio::query()->firstOrFail();

        $this->get('/portfolio-details/' . $portfolio->slug)
            ->assertOk()
            ->assertDontSee('adsbygoogle.js', false);
    }

    public function test_unknown_slug_redirects_instead_of_serving_another_project(): void
    {
        $this->seedCatalogue();

        // This used to return 200 with the first project, which made
        // /portfolio-details/<anything> an unbounded set of duplicate pages.
        $this->get('/portfolio-details/no-such-project')
            ->assertRedirect('/portfolio');
    }

    public function test_static_tab_urls_redirect_to_the_listing(): void
    {
        $this->seedCatalogue();

        $this->get('/portfolio-details?tab=shopify&item=1')
            ->assertRedirect('/portfolio');
    }

    public function test_sitemap_offers_the_listing_but_not_the_detail_pages(): void
    {
        $this->seedCatalogue();

        // /portfolio lives in the pages sitemap. It used to be in a portfolio
        // sitemap as well, which meant two files submitting the same URL with
        // different lastmod values; the portfolio section is gone.
        $body = $this->get('/sitemaps/pages.xml')->assertOk()->getContent();

        $this->assertStringContainsString('/portfolio<', $body);
        $this->assertStringNotContainsString('/portfolio-details/', $body);

        $this->get('/sitemaps/portfolio.xml')->assertNotFound();
    }

    public function test_the_portfolio_lastmod_reflects_when_the_catalogue_changed(): void
    {
        $this->seedCatalogue();

        // Deleting rows does not touch any surviving row's updated_at, so a lastmod
        // derived from the rows reported February and told Google not to bother
        // recrawling the page that had just had its false client claims removed. The
        // date is therefore stated, and has to be moved whenever the catalogue does.
        $body = $this->get('/sitemaps/pages.xml')->assertOk()->getContent();

        $this->assertMatchesRegularExpression(
            '~<loc>[^<]*/portfolio</loc>\s*<lastmod>2026-12-15~',
            preg_replace('/\s+/', ' ', $body)
        );
    }

    public function test_listing_page_stays_indexable(): void
    {
        $this->seedCatalogue();

        $this->get('/portfolio')
            ->assertOk()
            ->assertDontSee('name="robots" content="noindex', false);
    }
}
