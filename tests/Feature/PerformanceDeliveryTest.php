<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PerformanceDeliveryTest extends TestCase
{
    use RefreshDatabase;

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
}
