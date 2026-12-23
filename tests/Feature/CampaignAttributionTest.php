<?php

namespace Tests\Feature;

use App\Http\Middleware\ForcePrimaryDomain;
use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class CampaignAttributionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        config(['indexnow.enabled' => false]);
    }

    public function test_campaign_arrivals_render_without_redirect_and_keep_clean_canonicals(): void
    {
        $campaign = '?utm_source=partner_demo&utm_medium=referral&utm_campaign=crm_workflow';
        foreach (['/contact', '/custom-crm-development', '/blog'] as $path) {
            $response = $this->get('https://arsdeveloper.co.uk' . $path . $campaign)->assertOk();
            $response->assertHeader('Link', '<https://arsdeveloper.co.uk' . $path . '>; rel="canonical"')
                ->assertHeader('X-Robots-Tag', 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1')
                ->assertSee('<link rel="canonical" href="https://arsdeveloper.co.uk' . $path . '"', false);
            $this->assertNull($response->headers->get('Location'));
        }
        Http::assertNothingSent();
    }

    public function test_existing_single_source_directory_links_also_keep_attribution(): void
    {
        $this->get('https://arsdeveloper.co.uk/?utm_source=bizify')->assertOk()
            ->assertHeader('Link', '<https://arsdeveloper.co.uk>; rel="canonical"');
    }

    public function test_all_supported_campaign_codes_keep_values_and_query_order(): void
    {
        $params = ['utm_id', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term',
            'utm_content', 'utm_source_platform', 'utm_creative_format', 'utm_marketing_tactic'];
        $query = http_build_query(array_fill_keys($params, 'Code_1.example-test'));
        foreach (['contact', 'blog'] as $path) {
            $this->get('https://arsdeveloper.co.uk/' . $path . '?' . $query)->assertOk()
                ->assertHeader('Link', '<https://arsdeveloper.co.uk/' . $path . '>; rel="canonical"');
        }
        $this->get('https://arsdeveloper.co.uk/contact?utm_campaign=' . str_repeat('a', 80))->assertOk();
    }

    public function test_internal_pagination_does_not_reapply_external_campaign_labels(): void
    {
        for ($i = 0; $i < 13; $i++) {
            BlogPost::query()->create([
                'title' => 'Workflow example ' . $i, 'slug' => 'workflow-example-' . $i,
                'excerpt' => 'Fictional offline workflow.', 'content' => '<p>Offline example.</p>',
                'is_published' => true, 'published_at' => now()->subDay(),
            ]);
        }
        foreach (['utm_source=partner_demo&utm_medium=referral', 'q=Workflow&utm_source=partner_demo', 'utm_source=analytics_qa'] as $query) {
            $html = $this->get('https://arsdeveloper.co.uk/blog?' . $query)->assertOk()->getContent();
            $dom = new \DOMDocument;
            @$dom->loadHTML($html);
            $pagination = [];
            foreach ($dom->getElementsByTagName('a') as $link) {
                $href = $link->getAttribute('href');
                if (!str_contains($href, 'page=2')) continue;
                $pagination[] = $href;
                $this->assertStringNotContainsString('utm_', $href);
                if (str_contains($query, 'q=Workflow')) $this->assertStringContainsString('q=Workflow', $href);
                if (str_contains($query, 'analytics_qa')) $this->assertStringContainsString('analytics_qa=1', $href);
            }
            $this->assertNotEmpty($pagination);
        }
        Http::assertNothingSent();
    }

    public function test_campaigns_survive_filtering_and_real_pagination_stays_canonical(): void
    {
        $this->get('https://arsdeveloper.co.uk/blog?q=Business%20Automation&utm_source=partner_demo')
            ->assertOk()->assertHeader('X-Robots-Tag', 'noindex, follow')
            ->assertHeader('Link', '<https://arsdeveloper.co.uk/blog>; rel="canonical"');
        $this->get('https://arsdeveloper.co.uk/blog?page=2&utm_source=partner_demo')
            ->assertOk()->assertHeader('Link', '<https://arsdeveloper.co.uk/blog?page=2>; rel="canonical"')
            ->assertSee('<link rel="canonical" href="https://arsdeveloper.co.uk/blog?page=2"', false)
            ->assertHeader('X-Robots-Tag', 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1');
        $this->get('https://arsdeveloper.co.uk/blog?page=1&utm_source=partner_demo')
            ->assertStatus(301)->assertRedirect('https://arsdeveloper.co.uk/blog?utm_source=partner_demo');
    }

    public function test_qa_suppression_survives_blog_cleanup(): void
    {
        foreach (['analytics_qa=1', 'utm_source=analytics_qa'] as $query) {
            foreach (['contact', 'blog'] as $path) {
                $this->get('https://arsdeveloper.co.uk/' . $path . '?' . $query)
                    ->assertOk()->assertHeader('X-Robots-Tag', 'noindex, follow');
            }
        }
    }

    public function test_invalid_campaign_values_and_existing_blocked_parameters_are_cleaned(): void
    {
        foreach (['person@example.test', 'https://example.test/path', '', str_repeat('a', 81), ['nested']] as $invalid) {
            $query = http_build_query(['utm_source' => 'partner_demo', 'utm_content' => $invalid]);
            $this->get('https://arsdeveloper.co.uk/contact?' . $query)
                ->assertStatus(301)->assertRedirect('https://arsdeveloper.co.uk/contact?utm_source=partner_demo');
        }
        foreach (['gclid', 'fbclid', 'msclkid', 'token', 'session', 'region', 'sort', 'filter'] as $blocked) {
            $this->get('https://arsdeveloper.co.uk/contact?utm_source=partner_demo&' . $blocked . '=sample')
                ->assertStatus(301)->assertRedirect('https://arsdeveloper.co.uk/contact?utm_source=partner_demo');
        }
    }

    public function test_legacy_and_case_redirects_preserve_campaign_labels(): void
    {
        foreach (['contact.php', 'Contact'] as $path) {
            // Apache handles legacy paths before routing in production; exercise this
            // middleware independently without pretending Laravel matches every alias.
            $request = Request::create('https://arsdeveloper.co.uk/' . $path . '?utm_source=partner_demo');
            $response = (new ForcePrimaryDomain)->handle($request, fn () => new Response('unexpected'));
            $this->assertSame(301, $response->getStatusCode());
            $this->assertSame('https://arsdeveloper.co.uk/contact?utm_source=partner_demo', $response->headers->get('Location'));
        }
    }

    public function test_noncampaign_queries_and_private_pages_keep_their_noindex_policy(): void
    {
        foreach (['/contact?unknown=sample&utm_source=partner_demo', '/privacy-policy?utm_source=partner_demo'] as $path) {
            $this->get('https://arsdeveloper.co.uk' . $path)->assertOk()
                ->assertHeader('X-Robots-Tag', 'noindex, follow');
        }
        $next = fn () => new Response('<html><body>Private test</body></html>', 200, ['Content-Type' => 'text/html']);
        foreach (['/admin', '/client-portal/SampleToken', '/meeting/manage/SampleToken', '/review/SampleToken'] as $path) {
            $request = Request::create('https://arsdeveloper.co.uk' . $path . '?token=sample&utm_source=partner_demo');
            $response = (new ForcePrimaryDomain)->handle($request, $next);
            $this->assertSame(200, $response->getStatusCode());
            $this->assertSame('noindex, follow', $response->headers->get('X-Robots-Tag'));
            $this->assertSame('sample', $request->query('token'));
        }
    }

    public function test_head_arrivals_and_post_handling_do_not_break(): void
    {
        $this->head('https://arsdeveloper.co.uk/contact?utm_source=partner_demo')->assertOk();
        $request = Request::create('https://arsdeveloper.co.uk/contact?utm_source=sample&token=keep', 'POST', ['message' => 'offline']);
        $response = (new ForcePrimaryDomain)->handle($request, fn () => new Response('offline', 202));
        $this->assertSame(202, $response->getStatusCode());
        $this->assertSame('keep', $request->query('token'));
        $this->assertSame('offline', $request->request->get('message'));
    }
}
