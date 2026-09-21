<?php

namespace App\Http\Controllers\Api;

use App\Jobs\ProcessPaymentWebhookJob;
use App\Models\IntegrationWebhookEvent;
use Illuminate\Http\Request;

class PaymentWebhookController extends ApiController
{
    public function receive(Request $request, string $provider)
    {
        $secret = (string) config('services.payment_webhook_secret', env('PAYMENT_WEBHOOK_SECRET'));
        abort_if($secret === '', 503, 'Webhook de pagamento não configurado.');
        $timestamp = (int) $request->header('X-Webhook-Timestamp');
        $eventId = (string) $request->header('X-Webhook-Id');
        $signature = (string) $request->header('X-Webhook-Signature');
        abort_if($timestamp <= 0 || abs(time() - $timestamp) > 300, 400, 'Webhook expirado.');
        abort_if($eventId === '' || $signature === '', 400, 'Identidade do webhook ausente.');
        $expected = hash_hmac('sha256', $timestamp.'.'.$request->getContent(), $secret);
        abort_unless(hash_equals($expected, preg_replace('/^sha256=/', '', $signature)), 401, 'Assinatura inválida.');
        $payload = $request->json()->all();
        abort_if(! is_array($payload) || empty($payload['type']), 422, 'Evento inválido.');
        $event = IntegrationWebhookEvent::firstOrCreate(
            ['provider' => $provider, 'event_id' => $eventId],
            ['event_type' => $payload['type'], 'status' => 'received', 'signature_valid' => true, 'payload' => $payload, 'received_at' => now()]
        );
        if ($event->wasRecentlyCreated) ProcessPaymentWebhookJob::dispatch($event->id);
        return response()->json(['received' => true], 202);
    }
}
