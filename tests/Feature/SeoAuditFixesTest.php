<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use DOMDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoAuditFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_growth_hub_redirects_to_its_real_replacement(): void
    {
        foreach (['arsdeveloper.co.uk', 'www.arsdeveloper.co.uk'] as $host) {
            $this->get('https://' . $host . '/seo-hub')
                ->assertStatus(301)
                ->assertRedirect('https://arsdeveloper.co.uk/uk-growth-hub');
        }
        $this->get('https://arsdeveloper.co.uk/uk-growth-hub')
            ->assertOk()
            ->assertSee('href="https://arsdeveloper.co.uk/uk-growth-hub"', false);
        $this->get('https://arsdeveloper.co.uk/owner-nonexistent-seo-page')->assertNotFound();
    }

    public function test_service_structured_links_use_the_current_growth_hub(): void
    {
        foreach (['app-development', 'software-development', 'design-and-branding'] as $path) {
            $nodes = $this->nodes($this->get('https://arsdeveloper.co.uk/' . $path)->assertOk()->getContent());
            $links = [];
            foreach ($nodes as $node) {
                $links = array_merge($links, $node['significantLink'] ?? []);
            }
            $this->assertContains('https://arsdeveloper.co.uk/uk-growth-hub', $links, $path);
            $this->assertNotContains('https://arsdeveloper.co.uk/seo-hub', $links, $path);
        }
    }

    public function test_legal_pages_agree_with_their_existing_noindex_response_policy(): void
    {
        foreach (['privacy-policy', 'terms-and-conditions', 'cookie-policy', 'refund-policy', 'service-disclaimer'] as $path) {
            $response = $this->get('https://arsdeveloper.co.uk/' . $path)
                ->assertOk()
                ->assertHeader('X-Robots-Tag', 'noindex, follow');
            $dom = new DOMDocument();
            @$dom->loadHTML($response->getContent());
            $directives = [];
            foreach ($dom->getElementsByTagName('meta') as $meta) {
                $name = strtolower($meta->getAttribute('name'));
                if (in_array($name, ['robots', 'googlebot'], true)) {
                    $directives[$name] = $meta->getAttribute('content');
                }
            }
            $this->assertSame('noindex, follow', $directives['robots'] ?? null, $path . ': robots/header disagreement');
            $this->assertSame('noindex, follow', $directives['googlebot'] ?? null, $path . ': googlebot/header disagreement');
        }
    }

    private function nodes(string $html): array
    {
        $dom = new DOMDocument();
        @$dom->loadHTML($html);
        $nodes = [];
        foreach ($dom->getElementsByTagName('script') as $script) {
            if ($script->getAttribute('type') !== 'application/ld+json') {
                continue;
            }
            $data = json_decode($script->textContent, true, 512, JSON_THROW_ON_ERROR);
            $this->assertStringNotContainsString('<?php', $script->textContent);
            $nodes = array_merge($nodes, $data['@graph'] ?? [$data]);
        }

        return $nodes;
    }

    public function test_service_pages_have_one_page_entity_and_one_service_with_valid_contexts(): void
    {
        $paths = array_keys(require database_path('content/solution-pages.php'));
        $paths = array_merge($paths, ['search-engine-optimization', 'crm-development-uk', 'laravel-developer-uk']);

        foreach ($paths as $path) {
            $response = $this->get('https://arsdeveloper.co.uk/' . $path)->assertOk();
            $nodes = $this->nodes($response->getContent());
            $ids = array_column($nodes, '@id');
            $this->assertCount(count(array_unique($ids)), $ids, $path . ': repeated entity IDs');
            $this->assertCount(1, array_filter($nodes, fn ($n) => ($n['@type'] ?? '') === 'WebPage'), $path);
            $this->assertCount(1, array_filter($nodes, fn ($n) => ($n['@type'] ?? '') === 'Service'), $path);
            foreach ($nodes as $node) {
                $this->assertSame('https://schema.org', $node['@context'] ?? null, $path);
            }
        }
    }

    public function test_static_pages_do_not_publish_unmatched_faq_schema(): void
    {
        foreach (['/', '/services', '/digital-marketing', '/uk-growth-hub'] as $path) {
            $nodes = $this->nodes($this->get('https://arsdeveloper.co.uk' . $path)->assertOk()->getContent());
            $this->assertCount(0, array_filter($nodes, fn ($n) => ($n['@type'] ?? '') === 'FAQPage'), $path);
        }
        $nodes = $this->nodes($this->get('https://arsdeveloper.co.uk/search-engine-optimization')->assertOk()->getContent());
        $faqs = array_values(array_filter($nodes, fn ($n) => ($n['@type'] ?? '') === 'FAQPage'));
        $this->assertCount(1, $faqs);
        $this->assertCount(10, $faqs[0]['mainEntity']);
    }

    public function test_blog_category_filter_remains_usable_and_noindex(): void
    {
        $this->get('https://arsdeveloper.co.uk/blog?q=Business%20Automation')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, follow');
    }

    public function test_retopic_repairs_known_stale_canonical_but_preserves_external_canonical(): void
    {
        $map = require database_path('content/blog-retopic.php');
        $oldSlugs = array_keys($map);
        foreach (array_slice($oldSlugs, 0, 2) as $index => $old) {
            BlogPost::query()->create([
                'title' => $map[$old]['title'], 'slug' => $map[$old]['slug'],
                'excerpt' => 'A revised guide.', 'content' => '<p>Revised content.</p>',
                'canonical_url' => ($index ? 'https://publisher.example' : 'https://arsdeveloper.co.uk') . '/blog/' . $old,
                'is_published' => true, 'published_at' => now()->subDay(),
            ]);
        }
        $post = BlogPost::query()->where('slug', $map[$oldSlugs[0]]['slug'])->firstOrFail();
        $original = $post->canonical_url;
        $this->artisan('blog:retopic --dry-run')->assertSuccessful();
        $this->assertSame($original, $post->fresh()->canonical_url);
        $this->artisan('blog:retopic')->assertSuccessful();
        $this->assertNull($post->fresh()->canonical_url);
        $external = BlogPost::query()->where('slug', $map[$oldSlugs[1]]['slug'])->firstOrFail();
        $this->assertStringStartsWith('https://publisher.example/', $external->canonical_url);
        $this->artisan('blog:retopic')->assertSuccessful();
        $this->assertNull($post->fresh()->canonical_url);
        $this->get('https://arsdeveloper.co.uk/blog/' . $post->slug)->assertOk()
            ->assertSee('href="https://arsdeveloper.co.uk/blog/' . $post->slug . '"', false);
    }

    public function test_page_and_blog_sitemaps_do_not_repeat_urls(): void
    {
        $urls = [];
        foreach (['pages', 'blog'] as $section) {
            $xml = simplexml_load_string($this->get(route('sitemap.section', ['section' => $section]))->assertOk()->getContent());
            foreach ($xml->url as $entry) {
                $urls[] = (string) $entry->loc;
            }
        }
        $this->assertNotEmpty($urls);
        $this->assertCount(count(array_unique($urls)), $urls);
    }

    public function test_uk_copy_edit_preserves_links_code_and_the_post_slug(): void
    {
        $content = '<p>Fulfillment optimization for Shopify.</p>'
            . '<a href="/fulfillment?mode=optimize">Optimize fulfillment</a>'
            . '<pre><code>fulfillment optimize</code></pre>'
            . '<p>https://example.com/fulfillment</p>';
        $post = BlogPost::query()->create([
            'title' => 'Fulfillment Optimization', 'slug' => 'shopify-fulfillment',
            'excerpt' => 'Optimize fulfillment.', 'content' => $content,
            'is_published' => true, 'published_at' => now()->subDay(),
        ]);
        $this->artisan('blog:normalise-uk-copy --dry-run')->assertSuccessful();
        $this->assertSame($content, $post->fresh()->content);
        $this->artisan('blog:normalise-uk-copy')->assertSuccessful();
        $post->refresh();
        $this->assertSame('shopify-fulfillment', $post->slug);
        $this->assertSame('Fulfilment Optimisation', $post->title);
        $this->assertStringContainsString('<p>Fulfilment optimisation for Shopify.</p>', $post->content);
        $this->assertStringContainsString('href="/fulfillment?mode=optimize"', $post->content);
        $this->assertStringContainsString('<pre><code>fulfillment optimize</code></pre>', $post->content);
        $this->assertStringContainsString('https://example.com/fulfillment', $post->content);
        $this->artisan('blog:normalise-uk-copy')->expectsOutputToContain('already consistent');
    }

}
