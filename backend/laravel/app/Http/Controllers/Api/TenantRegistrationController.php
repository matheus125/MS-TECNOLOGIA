<?php

namespace App\Http\Controllers\Api;

use App\Models\CheckoutSession;
use App\Models\Plan;
use App\Models\TenantRegistration;
use App\Models\SaasPayment;
use App\Services\SecurityEventService;
use App\Services\TenantActivationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class TenantRegistrationController extends ApiController
{
    public function publicStore(Request $request, SecurityEventService $events): JsonResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:160'],
            'trade_name' => ['nullable', 'string', 'max:160'],
            'document' => ['nullable', 'string', 'max:30'],
            'responsible_name' => ['required', 'string', 'max:160'],
            'responsible_email' => ['required', 'email', 'max:160'],
            'responsible_phone' => ['nullable', 'string', 'max:40'],
            'selected_plan_id' => ['required', 'exists:plans,id'],
        ]);
        $data = array_map(fn ($value) => is_string($value) ? trim(strip_tags($value)) : $value, $data);

        $registration = TenantRegistration::create([
            ...$data,
            'status' => 'pending',
            'token' => Str::uuid()->toString(),
        ]);

        $events->record('tenant_registration_created', 'low', 'Cadastro público de empresa recebido.', null, $request);

        return $this->created(['received' => true], 'Cadastro recebido com sucesso.');
    }

    public function index(Request $request): JsonResponse
    {
        return $this->ok(TenantRegistration::query()
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate($request->integer('per_page', 20)));
    }

    public function show(TenantRegistration $tenantRegistration): JsonResponse
    {
        return $this->ok($tenantRegistration);
    }

    public function approve(TenantRegistration $tenantRegistration): JsonResponse
    {
        abort_if(in_array($tenantRegistration->status, ['rejected', 'converted'], true), 422, 'Cadastro não pode ser aprovado neste estado.');
        $tenantRegistration->update(['status' => 'approved', 'approved_at' => now()]);

        return $this->ok($tenantRegistration, 'Cadastro aprovado com sucesso.');
    }

    public function reject(Request $request, TenantRegistration $tenantRegistration): JsonResponse
    {
        $request->validate(['reason' => ['nullable', 'string', 'max:1000']]);
        abort_if($tenantRegistration->status === 'converted', 422, 'Cadastro já ativado não pode ser rejeitado.');
        $tenantRegistration->update(['status' => 'rejected']);

        return $this->ok($tenantRegistration, 'Cadastro rejeitado.');
    }

    public function createCheckout(TenantRegistration $tenantRegistration): JsonResponse
    {
        abort_unless($tenantRegistration->status === 'approved', 422, 'Cadastro precisa ser aprovado antes do checkout.');
        $plan = Plan::findOrFail($tenantRegistration->selected_plan_id);
        abort_if($plan->status !== 'active', 422, 'Plano inativo não pode gerar checkout.');
        $checkout = CheckoutSession::query()->where('tenant_registration_id', $tenantRegistration->id)->whereIn('status', ['pending', 'paid'])->latest()->first();
        if ($checkout) return $this->ok($checkout, 'Checkout existente reutilizado.');
        $checkout = CheckoutSession::create([
            'tenant_registration_id' => $tenantRegistration->id,
            'plan_id' => $plan->id,
            'amount' => $plan->price,
            'status' => 'pending',
            'expires_at' => now()->addDays(3),
        ]);

        return $this->created($checkout, 'Checkout criado com sucesso.');
    }

    public function markCheckoutPaid(CheckoutSession $checkoutSession, TenantActivationService $activation): JsonResponse
    {
        $result = DB::transaction(function () use ($checkoutSession, $activation): array {
            $checkoutSession = CheckoutSession::query()->lockForUpdate()->findOrFail($checkoutSession->id);
            if ($checkoutSession->status === 'paid' && $checkoutSession->saas_payment_id) {
                $activated = $activation->activate(TenantRegistration::findOrFail($checkoutSession->tenant_registration_id));
                return compact('checkoutSession', 'activated');
            }
            abort_if($checkoutSession->expires_at?->isPast(), 422, 'Checkout expirado.');
            $registration = TenantRegistration::findOrFail($checkoutSession->tenant_registration_id);
            abort_unless($registration->status === 'approved', 422, 'Cadastro precisa estar aprovado.');
            $checkoutSession->update(['status' => 'paid', 'paid_at' => now()]);
            $registration->update(['status' => 'paid']);
            $activated = $activation->activate($registration);
            $payment = SaasPayment::create([
                'tenant_id' => $activated['tenant']->id,
                'subscription_id' => $activated['subscription']->id,
                'checkout_session_id' => $checkoutSession->id,
                'amount' => $checkoutSession->amount,
                'status' => 'paid',
                'paid_at' => now(),
                'payment_method' => $checkoutSession->payment_method,
                'idempotency_key' => 'checkout-'.$checkoutSession->id,
            ]);
            $checkoutSession->update(['saas_payment_id' => $payment->id]);
            return compact('checkoutSession', 'activated');
        });
        $checkoutSession = $result['checkoutSession'];
        $activated = $result['activated'];

        return $this->ok([
            'checkout' => $checkoutSession->fresh(),
            'tenant' => $activated['tenant'],
            'admin' => $activated['admin'],
            'temporary_password' => $activated['password'],
        ], 'Pagamento confirmado e empresa ativada.');
    }
}
