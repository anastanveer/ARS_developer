<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The article has to be most of the article page.
 *
 * In November 2026 a crawl of the live blog found a median of 686 words of article
 * against 1,105 words of template inside <main> on every post: a sidebar listing
 * four posts from every category, a "Why This Article Is Trustworthy" box, a
 * "Buyer-intent SEO" byline and the resource links printed twice. Identical on all
 * 83 posts, it made each page mostly a copy of the others.
 */
class BlogTemplateChromeTest extends TestCase
{
    use RefreshDatabase;

    public function test_article_page_is_mostly_the_article(): void
    {
        $this->seed(\Database\Seeders\BlogPostSeeder::class);
        $this->seed(\Database\Seeders\SeoBlogPost2026Seeder::class);

        $post = BlogPost::query()->live()->orderBy('id')->firstOrFail();
        $html = $this->get('/blog/' . $post->slug)->assertOk()->getContent();

        foreach ([
            'Why This Article Is Trustworthy',
            'Buyer-intent SEO',
            'Cluster Guide',
            'Blog post overview and metadata',
            'Move from research into action',
        ] as $scaffolding) {
            $this->assertStringNotContainsString($scaffolding, $html);
        }

        preg_match('/<section class="blog-details">.*?<\/section>\s*<script>/s', $html, $section);
        $this->assertNotEmpty($section, 'Could not find the article section.');

        $words = static fn (string $markup): int => str_word_count(html_entity_decode(strip_tags(
            preg_replace('/<(script|style|form)\b.*?<\/\1>/s', ' ', $markup)
        )));

        $articleWords = $words((string) $post->content);
        $chromeWords = $words($section[0]) - $articleWords;

        $this->assertLessThan(
            330,
            $chromeWords,
            "The template adds {$chromeWords} words around a {$articleWords}-word article."
        );
        $this->assertLessThanOrEqual(9, substr_count($section[0], 'sidebar__post-content-meta') + substr_count($section[0], 'sidebar__category-list') * 3);
    }
}
