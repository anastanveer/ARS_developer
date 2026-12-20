<?php

namespace Tests\Feature;

use App\Support\ServicePageImages;
use DOMDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ServiceImageDimensionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_bundled_service_images_match_their_real_intrinsic_dimensions(): void
    {
        Http::preventStrayRequests();
        foreach (ServicePageImages::defaults() as $slug => $default) {
            $image = ServicePageImages::get($slug);
            $svg = simplexml_load_file(public_path($image['image']));
            $this->assertSame((int) $svg['width'], $image['width']);
            $this->assertSame((int) $svg['height'], $image['height']);
            $html = $this->get('https://arsdeveloper.co.uk/' . $slug)->assertOk()->getContent();
            $dom = new DOMDocument();
            @$dom->loadHTML($html);
            foreach ($dom->getElementsByTagName('img') as $img) {
                if (str_contains($img->getAttribute('src'), 'assets/images/services/') ||
                    str_contains($img->getAttribute('src'), 'services-details-') ||
                    str_contains($img->getAttribute('src'), 'page-header-shape-1.png')) {
                    $this->assertGreaterThan(0, (int) $img->getAttribute('width'), $slug);
                    $this->assertGreaterThan(0, (int) $img->getAttribute('height'), $slug);
                }
            }
        }
    }

    public function test_custom_images_are_preserved_without_invented_dimensions(): void
    {
        File::shouldReceive('exists')->once()->andReturn(true);
        File::shouldReceive('get')->once()->andReturn(json_encode([
            'software-development' => ['image' => 'https://example.test/custom.webp', 'alt' => 'Custom illustration'],
        ]));
        $image = ServicePageImages::get('software-development');
        $this->assertSame('https://example.test/custom.webp', $image['image']);
        $this->assertSame('Custom illustration', $image['alt']);
        $this->assertArrayNotHasKey('width', $image);
        $this->assertArrayNotHasKey('height', $image);
    }
}
