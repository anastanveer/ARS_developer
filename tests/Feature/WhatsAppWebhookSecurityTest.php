<?php

namespace Tests\Feature;

use App\Models\WhatsAppWebhookLog;
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppWebhookSecurityTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'Fictional-local-webhook-secret';

    protected function setUp(): void
    {
        parent::setUp();
        config(['whatsapp.app_secret' => self::SECRET]);
        Http::preventStrayRequests();
    }

    private function sendPayload(string $body, ?string $signature = null)
    {
        $server = ['CONTENT_TYPE' => 'application/json'];
        if ($signature !== null) $server['HTTP_X_HUB_SIGNATURE_256'] = $signature;
        return $this->call('POST', 'https://arsdeveloper.co.uk/whatsapp/webhook', [], [], [], $server, $body);
    }

    public function test_missing_configuration_fails_closed_before_storage_or_processing(): void
    {
        config(['whatsapp.app_secret' => '']);
        $this->sendPayload('{"entry":[]}')->assertStatus(503);
        $this->assertDatabaseCount('whatsapp_webhook_logs', 0);
        Http::assertNothingSent();
    }

    public function test_unsigned_or_invalidly_signed_requests_do_not_create_records(): void
    {
        foreach ([null, '', 'sha256=invalid', 'sha1=' . str_repeat('0', 40), 'sha256=' . str_repeat('0', 64)] as $signature) {
            $this->sendPayload('{"entry":[]}', $signature)->assertStatus(403);
        }
        $this->assertDatabaseCount('whatsapp_webhook_logs', 0);
        Http::assertNothingSent();
    }

    public function test_changing_the_raw_body_invalidates_an_existing_signature(): void
    {
        $signature = 'sha256=' . hash_hmac('sha256', '{"entry":[]}', self::SECRET);
        $this->sendPayload('{ "entry":[]}', $signature)->assertStatus(403);
        $this->assertDatabaseCount('whatsapp_webhook_logs', 0);
    }

    public function test_valid_signature_processes_only_the_approved_raw_payload(): void
    {
        $body = '{"object":"whatsapp_business_account","entry":[]}';
        $this->mock(WhatsAppService::class, function ($mock) {
            $mock->shouldReceive('parseWebhookPayload')->once()
                ->with(['object' => 'whatsapp_business_account', 'entry' => []])
                ->andReturn(['messages' => [], 'statuses' => []]);
        });
        $this->sendPayload($body, 'sha256=' . hash_hmac('sha256', $body, self::SECRET))
            ->assertOk()->assertJson(['success' => true, 'messages' => 0, 'statuses' => 0]);
        $this->assertDatabaseCount('whatsapp_webhook_logs', 1);
        $this->assertTrue(WhatsAppWebhookLog::firstOrFail()->processed);
        Http::assertNothingSent();
    }

    public function test_empty_verification_token_cannot_complete_the_handshake(): void
    {
        config(['whatsapp.verify_token' => '']);
        $this->get('https://arsdeveloper.co.uk/whatsapp/webhook?hub_mode=subscribe&hub_challenge=fictional')->assertForbidden();
    }

    public function test_explicit_verification_token_preserves_the_handshake(): void
    {
        config(['whatsapp.verify_token' => 'fictional-verify-token']);
        $this->get('https://arsdeveloper.co.uk/whatsapp/webhook?hub_mode=subscribe&hub_verify_token=fictional-verify-token&hub_challenge=fictional')
            ->assertOk()->assertSee('fictional');
    }
}
