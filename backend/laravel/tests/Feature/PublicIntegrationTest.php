<?php

namespace Tests\Feature;

use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class PublicIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_site_contact_enters_official_lead_source_and_does_not_expose_internal_record(): void
    {
        $response = $this->postJson('/api/public/contact', [
            'name' => '<b>Ana</b>', 'email' => 'ana@example.com', 'subject' => 'Contato', 'message' => '<script>x</script>Preciso de ajuda', 'website' => '',
        ]);
        $response->assertCreated()->assertJsonPath('data.received', true)->assertJsonMissingPath('data.id');
        $this->assertDatabaseHas('leads', ['email' => 'ana@example.com', 'source' => 'site', 'name' => 'Ana']);
        $this->assertSame('xPreciso de ajuda', Lead::first()->message);
    }

    public function test_public_spam_honeypot_is_rejected(): void
    {
        $this->postJson('/api/public/quote-request', ['name' => 'Bot', 'email' => 'bot@example.com', 'message' => 'x', 'website' => 'filled'])->assertStatus(422);
        $this->assertDatabaseCount('leads', 0);
    }

    public function test_payment_webhook_requires_signature_and_is_idempotent(): void
    {
        Queue::fake();
        config(['services.payment_webhook_secret' => 'secret']);
        $payload = ['type' => 'payment.succeeded', 'data' => ['checkout_session_id' => 10]];
        $body = json_encode($payload);
        $timestamp = time();
        $headers = [
            'HTTP_X_WEBHOOK_TIMESTAMP' => (string) $timestamp,
            'HTTP_X_WEBHOOK_ID' => 'evt-1',
            'HTTP_X_WEBHOOK_SIGNATURE' => hash_hmac('sha256', $timestamp.'.'.$body, 'secret'),
            'CONTENT_TYPE' => 'application/json',
        ];
        $this->call('POST', '/api/webhooks/acme/payments', [], [], [], $headers, $body)->assertStatus(202);
        $this->call('POST', '/api/webhooks/acme/payments', [], [], [], $headers, $body)->assertStatus(202);
        $this->assertDatabaseCount('integration_webhook_events', 1);
        Queue::assertPushed(\App\Jobs\ProcessPaymentWebhookJob::class, 1);
    }

    public function test_payment_webhook_rejects_invalid_signature(): void
    {
        config(['services.payment_webhook_secret' => 'secret']);
        $timestamp = time();
        $response = $this->withHeaders(['X-Webhook-Timestamp' => $timestamp, 'X-Webhook-Id' => 'evt-invalid', 'X-Webhook-Signature' => 'invalid'])->postJson('/api/webhooks/acme/payments', ['type' => 'payment.succeeded']);
        $response->assertUnauthorized();
        $this->assertDatabaseCount('integration_webhook_events', 0);
    }
}
