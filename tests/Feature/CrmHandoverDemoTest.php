<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrmHandoverDemoTest extends TestCase
{
    use RefreshDatabase;

    public function test_crm_demo_has_a_crawlable_fictional_fallback_and_existing_conversion_routes(): void
    {
        $this->get('https://arsdeveloper.co.uk/custom-crm-development')
            ->assertOk()
            ->assertSee('id="crm-handover-demo"', false)
            ->assertSee('Working workflow example')
            ->assertSee('It does not issue an invoice')
            ->assertSee('data-crm-handover disabled', false)
            ->assertSee('/resources/crm-workflow-worksheet.csv', false)
            ->assertSee('href="/contact"', false)
            ->assertSee('crm-handover-demo.js?v=20261223-1', false);
    }

    public function test_other_solution_pages_do_not_load_the_crm_demo_or_script(): void
    {
        foreach (['erp-software-development', 'ai-automation-uk'] as $slug) {
            $this->get('https://arsdeveloper.co.uk/' . $slug)
                ->assertOk()
                ->assertDontSee('id="crm-handover-demo"', false)
                ->assertDontSee('crm-handover-demo.js', false);
        }
    }
}
