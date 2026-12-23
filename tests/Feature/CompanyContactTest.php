<?php

namespace Tests\Feature;

use DOMDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_contact_links_and_company_schema_use_the_owner_uae_number(): void
    {
        $this->assertSame('+971542435418', config('company.phone'));
        foreach (['/', '/contact', '/custom-crm-development', '/design-and-branding', '/refund-policy'] as $path) {
            $html = $this->get('https://arsdeveloper.co.uk' . $path)->assertOk()->getContent();
            $this->assertStringContainsString('href="tel:+971542435418"', $html, $path);
            $this->assertStringNotContainsString('tel:+447478034328', $html, $path);
            $this->assertStringContainsString('https://wa.me/971542435418', $html, $path);
            $dom = new DOMDocument();
            @$dom->loadHTML($html);
            $phones = [];
            $walk = function ($value) use (&$walk, &$phones) {
                if (!is_array($value)) return;
                if (isset($value['telephone'])) $phones[] = $value['telephone'];
                foreach ($value as $child) if (is_array($child)) $walk($child);
            };
            foreach ($dom->getElementsByTagName('script') as $script) {
                if ($script->getAttribute('type') === 'application/ld+json') {
                    $walk(json_decode($script->textContent, true, 512, JSON_THROW_ON_ERROR));
                }
            }
            $this->assertContains('+971542435418', $phones, $path);
            $this->assertNotContains('+447478034328', $phones, $path);
        }
    }

    public function test_visible_phone_links_follow_the_same_company_configuration_as_schema(): void
    {
        config(['company.phone' => '+971500000000']);
        $this->get('https://arsdeveloper.co.uk/contact')->assertOk()
            ->assertSee('href="tel:+971500000000"', false)
            ->assertSee('UAE +971500000000')
            ->assertDontSee('href="tel:+971542435418"', false)
            ->assertSee('href="https://wa.me/971542435418"', false);
    }
}
