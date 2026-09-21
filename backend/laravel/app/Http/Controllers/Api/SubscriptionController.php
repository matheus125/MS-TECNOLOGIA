<?php

namespace App\Http\Controllers\Api;

use App\Models\Subscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SubscriptionController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        return $this->ok(Subscription::with(['plan'])
            ->when($request->filled('tenant_id'), fn ($query) => $query->where('tenant_id', $request->tenant_id))
            ->latest()
            ->paginate($request->integer('per_page', 20)));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'tenant_id' => ['required', 'exists:tenants,id'],
            'plan_id' => ['required', 'exists:plans,id'],
            'status' => ['required', Rule::in(['trial', 'active', 'past_due', 'cancelled', 'expired', 'suspended'])],
            'started_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'renewal_at' => ['nullable', 'date'],
            'trial_ends_at' => ['nullable', 'date'],
        ]);

        return $this->created(Subscription::create($data), 'Assinatura criada com sucesso.');
    }

    public function update(Request $request, Subscription $subscription): JsonResponse
    {
        $data = $request->validate([
            'plan_id' => ['sometimes', 'exists:plans,id'],
            'status' => ['sometimes', Rule::in(['trial', 'active', 'past_due', 'cancelled', 'expired', 'suspended'])],
            'ends_at' => ['nullable', 'date'],
            'renewal_at' => ['nullable', 'date'],
            'trial_ends_at' => ['nullable', 'date'],
            'cancelled_at' => ['nullable', 'date'],
        ]);

        $updated = DB::transaction(function () use ($subscription, $data): Subscription {
            $subscription = Subscription::query()->lockForUpdate()->findOrFail($subscription->id);
            if (isset($data['status']) && $data['status'] !== $subscription->status) {
                $allowed = [
                    'trial' => ['active', 'past_due', 'suspended', 'cancelled', 'expired'],
                    'active' => ['past_due', 'suspended', 'cancelled', 'expired'],
                    'past_due' => ['active', 'suspended', 'cancelled', 'expired'],
                    'suspended' => ['active', 'cancelled', 'expired'],
                    'cancelled' => [],
                    'expired' => [],
                ];
                abort_unless(in_array($data['status'], $allowed[$subscription->status] ?? [], true), 422, 'Transição de assinatura inválida.');
                if ($data['status'] === 'cancelled' && empty($data['cancelled_at'])) {
                    $data['cancelled_at'] = now();
                }
            }
            $subscription->update($data);
            return $subscription->fresh('plan');
        });

        return $this->ok($updated, 'Assinatura atualizada com sucesso.');
    }
}
