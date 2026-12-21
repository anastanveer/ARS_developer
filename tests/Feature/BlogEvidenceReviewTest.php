<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Support\BlogEvidenceReview;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogEvidenceReviewTest extends TestCase
{
    use RefreshDatabase;

    private function fixtures(): array
    {
        return json_decode(file_get_contents(base_path('tests/Fixtures/blog-evidence-review.json')), true, 512, JSON_THROW_ON_ERROR);
    }

    public function test_review_is_bounded_and_idempotent(): void
    {
        foreach ($this->fixtures() as $fixture) {
            $after = BlogEvidenceReview::revise($fixture['slug'], $fixture['content']);
            $this->assertStringNotContainsString('Across 50+', $after);
            $this->assertStringContainsString('<a href="/pricing">Compare plans</a>', $after);
            $this->assertStringContainsString('<h2>Keep the existing section</h2>', $after);
            $this->assertSame($after, BlogEvidenceReview::revise($fixture['slug'], $after));
            $this->assertSame($fixture['content'], BlogEvidenceReview::revise('unrelated-article', $fixture['content']));
            $ownerEdit = str_replace('Across 50+', 'Owner-reviewed evidence across 60', $fixture['content']);
            $this->assertSame($ownerEdit, BlogEvidenceReview::revise($fixture['slug'], $ownerEdit));
        }
    }

    public function test_dry_run_preserves_content_then_apply_backs_up_and_preserves_identity(): void
    {
        Storage::fake('local');
        $fixture = $this->fixtures()[0];
        $post = BlogPost::create(['title' => 'Existing useful title', 'slug' => $fixture['slug'], 'content' => $fixture['content'], 'excerpt' => 'Keep this excerpt', 'meta_title' => 'Keep this SEO title', 'published_at' => '2026-08-31 09:00:00', 'is_published' => true]);
        $before = $post->fresh();
        $this->artisan('blog:review-evidence', ['--dry-run' => true])->assertExitCode(0);
        $this->assertSame($before->content, $post->fresh()->content);
        $this->assertSame([], Storage::disk('local')->allFiles());
        $this->artisan('blog:review-evidence')->assertExitCode(0);
        $after = $post->fresh();
        $this->assertStringNotContainsString('Across 50+', $after->content);
        foreach (['title','slug','excerpt','meta_title','published_at','is_published'] as $field) {
            $this->assertEquals($before->$field, $after->$field, $field);
        }
        $files = Storage::disk('local')->allFiles('seo-editorial-review');
        $this->assertCount(1, $files);
        $backup = json_decode(Storage::disk('local')->get($files[0]), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame($before->content, $backup[$post->id]['before']);
        $this->artisan('blog:review-evidence')->assertExitCode(0);
        $this->assertCount(1, Storage::disk('local')->allFiles('seo-editorial-review'));
    }
}
