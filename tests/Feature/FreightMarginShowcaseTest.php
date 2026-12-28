<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Portfolio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FreightMarginShowcaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        Storage::fake('local');
        Http::preventStrayRequests();
    }

    public function test_dry_run_does_not_publish_or_write_a_backup(): void
    {
        $this->artisan('content:publish-freightmargin', ['--dry-run' => true])->assertSuccessful();
        $this->assertDatabaseCount('blog_posts', 0);
        $this->assertDatabaseCount('portfolios', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_publication_is_targeted_and_later_admin_edits_survive_repeated_deployment(): void
    {
        $otherPost = BlogPost::create(['title' => 'Unrelated article', 'slug' => 'unrelated', 'content' => '<p>Keep this article.</p>', 'is_published' => true]);
        $otherCase = Portfolio::create(['title' => 'Unrelated project', 'slug' => 'unrelated-case', 'description' => 'Keep this project.', 'is_published' => true]);
        $postBefore = $otherPost->fresh()->getAttributes();
        $caseBefore = $otherCase->fresh()->getAttributes();
        $this->artisan('content:publish-freightmargin')->assertSuccessful();
        $this->assertDatabaseCount('blog_posts', 2);
        $this->assertDatabaseCount('portfolios', 2);
        $this->assertSame($postBefore, $otherPost->fresh()->getAttributes());
        $this->assertSame($caseBefore, $otherCase->fresh()->getAttributes());
        $post = BlogPost::where('slug', 'freight-invoice-reconciliation-evidence-based-review-workflow')->firstOrFail();
        $post->update(['title' => 'A later owner edit']);
        $this->artisan('content:publish-freightmargin')->assertSuccessful();
        $this->assertSame('A later owner edit', $post->fresh()->title);
        $this->assertDatabaseCount('blog_posts', 2);
        $this->assertCount(1, Storage::disk('local')->files('content-backups'));
    }

    public function test_matching_drafts_are_backed_up_and_improved_without_duplicates(): void
    {
        $post = BlogPost::create(['title' => 'FreightMargin draft', 'slug' => 'freight-invoice-reconciliation-evidence-based-review-workflow', 'content' => '<p>Original draft.</p>', 'is_published' => false, 'published_at' => now()->addMonth()]);
        Portfolio::create(['title' => 'FreightMargin draft', 'slug' => 'freightmargin-ai-revenue-assurance-prototype', 'description' => 'Original case.', 'is_published' => false]);
        $this->artisan('content:publish-freightmargin')->assertSuccessful();
        $this->assertDatabaseCount('blog_posts', 1);
        $this->assertDatabaseCount('portfolios', 1);
        $this->assertTrue($post->fresh()->isLivePublicly());
        $backup = json_decode(Storage::disk('local')->get(Storage::disk('local')->files('content-backups')[0]), true);
        $this->assertSame('<p>Original draft.</p>', $backup['blog']['content']);
        $this->assertSame('Original case.', $backup['portfolio']['description']);
    }

    public function test_conflicting_existing_slug_stops_both_publications(): void
    {
        BlogPost::create(['title' => 'FreightMargin existing draft', 'slug' => 'existing-product-url', 'content' => '<p>Preserve the existing URL.</p>', 'is_published' => false]);
        $this->artisan('content:publish-freightmargin')->assertFailed();
        $this->assertDatabaseCount('blog_posts', 1);
        $this->assertDatabaseCount('portfolios', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_multiple_matches_stop_publication_without_merging_or_deleting(): void
    {
        foreach (['one', 'two'] as $slug) {
            Portfolio::create(['title' => 'FreightMargin ' . $slug, 'slug' => $slug, 'is_published' => false]);
        }
        $this->artisan('content:publish-freightmargin')->assertFailed();
        $this->assertDatabaseCount('blog_posts', 0);
        $this->assertDatabaseCount('portfolios', 2);
    }

    public function test_failed_backup_prevents_both_content_writes(): void
    {
        $disk = \Mockery::mock(\Illuminate\Filesystem\FilesystemAdapter::class);
        $disk->shouldReceive('exists')->once()->andReturn(false);
        $disk->shouldReceive('put')->once()->withArgs(fn ($path, $body) => str_starts_with($path, 'content-backups/') && json_decode($body, true)['blog'] === null)->andReturn(false);
        Storage::shouldReceive('disk')->with('local')->andReturn($disk);
        $this->artisan('content:publish-freightmargin')->assertFailed();
        $this->assertDatabaseCount('blog_posts', 0);
        $this->assertDatabaseCount('portfolios', 0);
    }

    public function test_new_case_is_substantive_indexable_and_in_sitemap_while_legacy_cases_stay_unchanged(): void
    {
        $this->artisan('content:publish-freightmargin')->assertSuccessful();
        Portfolio::create(['title' => 'Legacy project', 'slug' => 'legacy-case', 'is_published' => true]);
        $case = $this->get('https://arsdeveloper.co.uk/portfolio-details/freightmargin-ai-revenue-assurance-prototype')->assertOk();
        $case->assertHeader('X-Robots-Tag', 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1');
        $case->assertSee('Internal product', false)->assertSee('Python')->assertSee('FastAPI')->assertSee('synthetic documents');
        $dom = new \DOMDocument();
        @$dom->loadHTML($case->getContent());
        $xpath = new \DOMXPath($dom);
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame(1, $xpath->query('//*[@id="main-content"]')->length);
        $this->assertSame('index, follow', $xpath->query('//meta[@name="robots"]')->item(0)->getAttribute('content'));
        $this->assertSame('https://arsdeveloper.co.uk/portfolio-details/freightmargin-ai-revenue-assurance-prototype', $xpath->query('//link[@rel="canonical"]')->item(0)->getAttribute('href'));
        $schemas = [];
        foreach ($xpath->query('//script[@type="application/ld+json"]') as $node) {
            $schemas[] = json_decode($node->textContent, true, 512, JSON_THROW_ON_ERROR);
        }
        $this->assertNotEmpty(array_filter($schemas, fn ($schema) => ($schema['@type'] ?? '') === 'CreativeWork'));
        $this->get('https://arsdeveloper.co.uk/portfolio-details/legacy-case')->assertOk()->assertSee('noindex, follow', false);
        $this->get('https://arsdeveloper.co.uk/sitemaps/pages.xml')->assertOk()
            ->assertSee('/portfolio-details/freightmargin-ai-revenue-assurance-prototype', false)->assertDontSee('/portfolio-details/legacy-case', false);
        $this->get('https://arsdeveloper.co.uk/sitemaps/blog.xml')->assertOk()->assertSee('/blog/freight-invoice-reconciliation-evidence-based-review-workflow', false);
    }

    public function test_article_lists_and_enquiry_links_use_the_two_distinct_paths(): void
    {
        $this->artisan('content:publish-freightmargin')->assertSuccessful();
        $blog = $this->get('https://arsdeveloper.co.uk/blog/freight-invoice-reconciliation-evidence-based-review-workflow')->assertOk();
        $blog->assertSee('An Evidence-Based Review Workflow')->assertSee('source documents')
            ->assertSee('https://wa.me/971542435418', false)->assertSee('mailto:info@freightmargin.arsdeveloper.com', false)
            ->assertSee('/portfolio-details/freightmargin-ai-revenue-assurance-prototype', false)->assertSee('freight-evidence-hero-480.webp', false);
        $this->get('https://arsdeveloper.co.uk/blog')->assertOk()->assertSee('Freight Invoice Reconciliation');
        $this->get('https://arsdeveloper.co.uk/portfolio')->assertOk()->assertSee('FreightMargin AI');
    }
}
