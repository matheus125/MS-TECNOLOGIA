<?php

namespace App\Http\Controllers\Api;

use App\Models\SaasPayment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SaasPaymentController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        return $this->ok(SaasPayment::query()
            ->when($request->filled('tenant_id'), fn ($query) => $query->where('tenant_id', $request->tenant_id))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate($request->integer('per_page', 20)));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'tenant_id' => ['required', 'exists:tenants,id'],
            'subscription_id' => ['nullable', 'exists:subscriptions,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'due_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['pending', 'paid', 'overdue', 'cancelled'])],
            'payment_method' => ['nullable', 'string', 'max:80'],
            'transaction_code' => ['nullable', 'string', 'max:160'],
            'idempotency_key' => ['nullable', 'string', 'max:120'],
        ]);
        $key = $data['idempotency_key'] ?? $request->header('Idempotency-Key');
        if ($key) {
            $existing = SaasPayment::where('idempotency_key', $key)->first();
            if ($existing) return $this->ok($existing, 'Pagamento SaaS já processado.');
            $data['idempotency_key'] = $key;
        }
        $payment = DB::transaction(fn () => SaasPayment::create($data));
        return $this->created($payment, 'Pagamento SaaS criado com sucesso.');
    }

    public function update(Request $request, SaasPayment $saasPayment): JsonResponse
    {
        $data = $request->validate([
            'amount' => ['sometimes', 'numeric', 'min:0'],
            'due_date' => ['nullable', 'date'],
            'paid_at' => ['nullable', 'date'],
            'status' => ['sometimes', Rule::in(['pending', 'paid', 'overdue', 'cancelled'])],
            'payment_method' => ['nullable', 'string', 'max:80'],
            'transaction_code' => ['nullable', 'string', 'max:160'],
        ]);
        $updated = DB::transaction(function () use ($saasPayment, $data): SaasPayment {
            $payment = SaasPayment::query()->lockForUpdate()->findOrFail($saasPayment->id);
            if (isset($data['status']) && $data['status'] !== $payment->status) {
                $allowed = [
                    'pending' => ['paid', 'overdue', 'cancelled'],
                    'overdue' => ['paid', 'cancelled'],
                    'paid' => ['cancelled'],
                    'cancelled' => [],
                ];
                abort_unless(in_array($data['status'], $allowed[$payment->status] ?? [], true), 422, 'Transição de pagamento inválida.');
                if ($data['status'] === 'paid' && empty($data['paid_at'])) $data['paid_at'] = now();
            }
            $payment->update($data);
            return $payment->fresh();
        });
        return $this->ok($updated, 'Pagamento SaaS atualizado com sucesso.');
    }
}
