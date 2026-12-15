<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioEvidenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_app_is_discoverable_without_mutating_cms_records(): void
    {
        $response = $this->get('https://arsdeveloper.co.uk/portfolio')->assertOk();
        $response->assertSee('portfolio-packslip-shopify-app', false)
            ->assertSee('https://apps.shopify.com/packslip-dev', false)
            ->assertSee('fictional sample orders')
            ->assertSee('data-portfolio-filter="shopify"', false);
        $this->assertDatabaseCount('portfolios', 0);
    }

    public function test_owner_published_packslip_record_is_not_duplicated(): void
    {
        Portfolio::create(['title' => 'PackSlip owner delivery notes', 'slug' => 'packslip-owner-case', 'category' => 'Shopify', 'excerpt' => 'Owner-approved scope.', 'project_url' => 'https://apps.shopify.com/packslip-dev', 'is_published' => true]);
        $response = $this->get('https://arsdeveloper.co.uk/portfolio')->assertOk();
        $response->assertDontSee('portfolio-packslip-shopify-app', false)
            ->assertSee('PackSlip owner delivery notes')->assertSee('Owner-approved scope.');
        $this->assertDatabaseCount('portfolios', 1);
    }

    public function test_generic_display_names_preserve_later_owner_edits(): void
    {
        $project = Portfolio::create(['title' => 'WordPress Project 1', 'slug' => 'wordpress-project-1', 'category' => 'WordPress', 'is_published' => true]);
        $this->get('https://arsdeveloper.co.uk/portfolio')->assertOk()->assertSee('TLC Plumbing Service Website');
        $this->assertSame('WordPress Project 1', $project->fresh()->title);
        $project->update(['title' => 'Owner-approved project title']);
        $this->get('https://arsdeveloper.co.uk/portfolio')->assertOk()->assertSee('Owner-approved project title');
        $this->assertSame('Owner-approved project title', $project->fresh()->title);
    }
}
