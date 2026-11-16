<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogRetireTest extends TestCase
{
    use RefreshDatabase;

    private function makePost(string $slug, string $content = '<p>Body.</p>'): BlogPost
    {
        return BlogPost::query()->create([
            'title' => ucfirst(str_replace('-', ' ', $slug)),
            'slug' => $slug,
            'excerpt' => 'Excerpt for ' . $slug,
            'content' => $content,
            'is_published' => true,
            'published_at' => now()->subDays(10),
        ]);
    }

    public function test_map_never_redirects_to_a_retired_post_or_to_itself(): void
    {
        $map = require database_path('content/blog-retired.php');

        $this->assertNotEmpty($map);
        foreach ($map as $slug => $target) {
            $this->assertNotSame($slug, $target);
            $this->assertArrayNotHasKey($target, $map, "{$slug} redirects to {$target}, which is itself retired.");
        }
    }

    public function test_retired_post_redirects_and_its_inbound_links_follow(): void
    {
        $map = require database_path('content/blog-retired.php');
        $slug = array_key_first($map);
        $target = $map[$slug];

        $this->makePost($slug);
        $this->makePost($target);
        $linking = $this->makePost('a-post-that-links', '<p>See <a href="/blog/' . $slug . '">the guide</a>.</p>');

        $this->artisan('blog:retire')->assertSuccessful();

        $this->assertFalse((bool) BlogPost::query()->where('slug', $slug)->value('is_published'));
        $this->assertSame(1, BlogPost::query()->where('slug', $slug)->count(), 'Retiring must not delete.');
        $this->get('/blog/' . $slug)->assertRedirect('/blog/' . $target)->assertStatus(301);
        $this->get('/blog/' . $target)->assertOk();

        $html = $this->get('/blog/' . $linking->slug)->assertOk()->getContent();
        $this->assertStringContainsString('href="/blog/' . $target . '">the guide</a>', $html);
        $this->assertStringNotContainsString('/blog/' . $slug . '"', $html);

        // Second run changes nothing.
        $this->artisan('blog:retire')->expectsOutputToContain('Retired 0 post(s).');
    }

    public function test_post_stays_published_when_its_replacement_is_missing(): void
    {
        $map = require database_path('content/blog-retired.php');
        $slug = array_key_first($map);
        $this->makePost($slug);

        $this->artisan('blog:retire')->assertSuccessful();

        $this->assertTrue((bool) BlogPost::query()->where('slug', $slug)->value('is_published'));
        $this->get('/blog/' . $slug)->assertOk();
    }
}
