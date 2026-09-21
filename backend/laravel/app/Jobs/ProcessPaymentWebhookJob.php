<?php

namespace App\Jobs;

use App\Models\CheckoutSession;
use App\Models\IntegrationWebhookEvent;
use App\Models\SaasPayment;
use App\Models\TenantRegistration;
use App\Services\TenantActivationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class ProcessPaymentWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, SerializesModels;

    public function __construct(public int $eventId) {}

    public function handle(TenantActivationService $activation): void
    {
        try {
            DB::transaction(function () use ($activation): void {
            $event = IntegrationWebhookEvent::lockForUpdate()->findOrFail($this->eventId);
            if ($event->status === 'processed') return;
                $payload = $event->payload;
                if ($event->event_type !== 'payment.succeeded') {
                    $event->update(['status' => 'processed', 'processed_at' => now()]);
                    return;
                }
                $checkoutId = data_get($payload, 'data.checkout_session_id', data_get($payload, 'checkout_session_id'));
                $checkout = CheckoutSession::lockForUpdate()->findOrFail($checkoutId);
                if ($checkout->status !== 'paid') {
                    $registration = TenantRegistration::findOrFail($checkout->tenant_registration_id);
                    abort_unless($registration->status === 'approved', 422, 'Cadastro não aprovado.');
                    $checkout->update(['status' => 'paid', 'paid_at' => now(), 'payment_method' => data_get($payload, 'data.payment_method')]);
                    $registration->update(['status' => 'paid']);
                    $activated = $activation->activate($registration);
                    $payment = SaasPayment::firstOrCreate(['idempotency_key' => 'webhook-'.$event->provider.'-'.$event->event_id], ['tenant_id' => $activated['tenant']->id, 'subscription_id' => $activated['subscription']->id, 'checkout_session_id' => $checkout->id, 'amount' => $checkout->amount, 'status' => 'paid', 'paid_at' => now(), 'payment_method' => $checkout->payment_method]);
                    $checkout->update(['saas_payment_id' => $payment->id]);
                }
                $event->update(['status' => 'processed', 'processed_at' => now(), 'error' => null]);
            });
        } catch (\Throwable $exception) {
            IntegrationWebhookEvent::whereKey($this->eventId)->update(['status' => 'failed', 'error' => $exception->getMessage()]);
            throw $exception;
        }
    }
}
