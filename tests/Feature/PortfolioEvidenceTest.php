<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioEvidenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_app_is_discoverable_without_mutating_cms_records(): void
    {
        $response = $this->get('https://arsdeveloper.co.uk/portfolio')->assertOk();
        $response->assertSee('portfolio-packslip-shopify-app', false)
            ->assertSee('https://apps.shopify.com/packslip-dev', false)
            ->assertSee('fictional sample orders')
            ->assertSee('data-portfolio-filter="shopify"', false);
        $this->assertDatabaseCount('portfolios', 0);
    }

    public function test_owner_published_packslip_record_is_not_duplicated(): void
    {
        Portfolio::create(['title' => 'PackSlip owner delivery notes', 'slug' => 'packslip-owner-case', 'category' => 'Shopify', 'excerpt' => 'Owner-approved scope.', 'project_url' => 'https://apps.shopify.com/packslip-dev', 'is_published' => true]);
        $response = $this->get('https://arsdeveloper.co.uk/portfolio')->assertOk();
        $response->assertDontSee('portfolio-packslip-shopify-app', false)
            ->assertSee('PackSlip owner delivery notes')->assertSee('Owner-approved scope.');
        $this->assertDatabaseCount('portfolios', 1);
    }

    public function test_generic_display_names_preserve_later_owner_edits(): void
    {
        $project = Portfolio::create(['title' => 'WordPress Project 1', 'slug' => 'wordpress-project-1', 'category' => 'WordPress', 'is_published' => true]);
        $this->get('https://arsdeveloper.co.uk/portfolio')->assertOk()->assertSee('TLC Plumbing Service Website');
        $this->assertSame('WordPress Project 1', $project->fresh()->title);
        $project->update(['title' => 'Owner-approved project title']);
        $this->get('https://arsdeveloper.co.uk/portfolio')->assertOk()->assertSee('Owner-approved project title');
        $this->assertSame('Owner-approved project title', $project->fresh()->title);
    }

    public function test_portfolio_sitemap_uses_the_latest_template_or_product_change(): void
    {
        $project = Portfolio::create(['title' => 'FreightMargin internal prototype', 'slug' => 'freightmargin-ai-revenue-assurance-prototype', 'is_published' => true]);
        $readDates = function (): array {
            $response = $this->get('https://arsdeveloper.co.uk/sitemaps/pages.xml')->assertOk();
            $dates = [];
            foreach (simplexml_load_string($response->getContent())->url as $entry) {
                $dates[(string) $entry->loc] = substr((string) $entry->lastmod, 0, 10);
            }
            return $dates;
        };
        $project->forceFill(['updated_at' => '2026-12-14 00:00:00'])->saveQuietly();
        $dates = $readDates();
        $this->assertSame('2026-12-15', $dates['https://arsdeveloper.co.uk/portfolio']);
        $this->assertSame('2026-12-14', $dates['https://arsdeveloper.co.uk/portfolio-details/'.$project->slug]);
        $this->travelTo(now()->parse('2026-12-16 12:00:00'));
        $project->forceFill(['updated_at' => '2026-12-16 00:00:00'])->saveQuietly();
        $dates = $readDates();
        $this->assertSame('2026-12-16', $dates['https://arsdeveloper.co.uk/portfolio']);
        $this->travelBack();
    }
}
