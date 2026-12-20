<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;
use App\Models\Portfolio;

class PerformanceDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_uses_verified_image_variants_and_preserves_custom_images(): void
    {
        Http::preventStrayRequests();
        config(['indexnow.enabled' => false]);
        $project = Portfolio::create([
            'title' => 'Owner portfolio test', 'slug' => 'owner-portfolio-test',
            'image_path' => 'assets/Portfolio/WordPress/1.avif',
            'category' => 'WordPress', 'is_published' => true,
        ]);
        $this->get('https://arsdeveloper.co.uk/')->assertOk()
            ->assertSee('portfolio-thumbs/wordpress-1-320.avif 320w', false)
            ->assertSee('portfolio-thumbs/wordpress-1-640.avif 640w', false);
        $project->update(['image_path' => 'assets/owner-custom-image.webp']);
        $this->get('https://arsdeveloper.co.uk/')->assertOk()
            ->assertSee('assets/owner-custom-image.webp', false)
            ->assertDontSee('portfolio-thumbs/wordpress-1-320.avif', false);
        $this->assertSame('assets/owner-custom-image.webp', $project->fresh()->image_path);
        Http::assertNothingSent();
    }

    public function test_protected_forms_use_one_local_manager_without_eager_google_api(): void
    {
        Http::preventStrayRequests();
        config(['recaptcha.enabled' => true, 'recaptcha.site_key' => 'offline-public-key']);
        foreach (['/', '/contact', '/book'] as $path) {
            $html = $this->get('https://arsdeveloper.co.uk' . $path)->assertOk()->getContent();
            $this->assertSame(1, substr_count($html, '/assets/js/recaptcha-loader.js'));
            $this->assertStringContainsString('window.arsRecaptchaEnabled = true', $html);
            $this->assertStringContainsString('offline-public-key', $html);
            $this->assertStringNotContainsString('<script src="https://www.google.com/recaptcha/api.js', $html);
            $this->assertStringContainsString('name="_token"', $html);
            $this->assertStringContainsString(route('contact.submit'), $html);
        }
    }

    public function test_existing_fonts_and_named_controls_are_available_in_public_html(): void
    {
        $html = $this->get('https://arsdeveloper.co.uk/')->assertOk()->getContent();
        $this->assertStringContainsString('/assets/css/local-fonts.css', $html);
        $this->assertStringNotContainsString('href="https://fonts.googleapis.com/css2', $html);
        foreach (['Open mobile navigation', 'Close mobile navigation', 'Submit site search', 'Search this website', 'Open support chat'] as $name) {
            $this->assertStringContainsString('aria-label="' . $name . '"', $html);
        }
        $this->assertStringContainsString('/assets/js/chat-loader.js', $html);
        $this->assertStringContainsString('data-chat-src=', $html);
        $this->assertStringContainsString('ca-pub-9027630763788678', $html);
        $this->assertStringContainsString('G-S9CN4PVV3B', $html);
    }

    public function test_split_host_renders_without_new_assets_in_application_public_folder(): void
    {
        Http::preventStrayRequests();
        config(['recaptcha.enabled' => true, 'recaptcha.site_key' => 'offline-public-key']);
        $original = public_path();
        $temporary = sys_get_temp_dir() . '/' . uniqid('ars-split-public-', true);
        mkdir($temporary . '/assets/js', 0700, true);
        file_put_contents($temporary . '/assets/js/chat-widget.js', '// Existing legacy file only.');
        $this->app->usePublicPath($temporary);
        try {
            foreach (['/', '/contact', '/book'] as $path) {
                $this->get('https://arsdeveloper.co.uk' . $path)->assertOk()
                    ->assertSee('local-fonts.css?v=health-20261212-2', false)
                    ->assertSee('recaptcha-loader.js?v=health-20261212-2', false);
            }
        } finally {
            $this->app->usePublicPath($original);
            unlink($temporary . '/assets/js/chat-widget.js');
            rmdir($temporary . '/assets/js');
            rmdir($temporary . '/assets');
            rmdir($temporary);
        }
    }

    public function test_disabled_captcha_setting_is_retained(): void
    {
        config(['recaptcha.enabled' => false]);
        $html = $this->get('https://arsdeveloper.co.uk/contact')->assertOk()->getContent();
        $this->assertStringNotContainsString('/assets/js/recaptcha-loader.js', $html);
        $this->assertStringNotContainsString('window.arsRecaptchaEnabled = true', $html);
    }
    public function test_commercial_journeys_stay_ad_free_while_indexable_blog_retains_ads(): void
    {
        Http::preventStrayRequests();
        config(['indexnow.enabled' => false]);
        foreach (['/', '/software-development', '/pricing', '/portfolio', '/contact', '/book'] as $path) {
            $html = $this->get('https://arsdeveloper.co.uk' . $path)->assertOk()->getContent();
            $this->assertStringNotContainsString('/assets/js/adsense-loader.js', $html);
            $this->assertStringNotContainsString('href="https://pagead2.googlesyndication.com"', $html);
        }
        $this->get('https://arsdeveloper.co.uk/')->assertOk()
            ->assertSee('name="google-adsense-account" content="ca-pub-9027630763788678"', false);
        $post = \App\Models\BlogPost::create([
            'title' => 'Owner ad-policy test', 'slug' => 'owner-ad-policy-test',
            'category' => 'Owner QA', 'author_name' => 'Owner QA',
            'excerpt' => 'Offline policy fixture.', 'content' => '<p>Offline policy fixture.</p>',
            'is_published' => true,
        ]);
        foreach (['/blog', '/blog/' . $post->slug] as $path) {
            $this->get('https://arsdeveloper.co.uk' . $path)->assertOk()
                ->assertSee('/assets/js/adsense-loader.js', false);
        }
        $post->update(['meta_robots' => 'noindex, follow']);
        $this->get('https://arsdeveloper.co.uk/blog/' . $post->slug)->assertOk()
            ->assertDontSee('/assets/js/adsense-loader.js', false);
        Http::assertNothingSent();
    }

}
