<?php

namespace App\Http\Controllers\Api;

use App\Models\Plan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlanController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        return $this->ok(Plan::query()
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->orderBy('price')
            ->paginate($request->integer('per_page', 20)));
    }

    public function store(Request $request): JsonResponse
    {
        return $this->created(Plan::create($this->validatePlan($request)), 'Plano criado com sucesso.');
    }

    public function update(Request $request, Plan $plan): JsonResponse
    {
        $plan->update($this->validatePlan($request));

        return $this->ok($plan, 'Plano atualizado com sucesso.');
    }

    private function validatePlan(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'billing_cycle' => ['required', Rule::in(['monthly', 'quarterly', 'semiannual', 'annual'])],
            'max_users' => ['nullable', 'integer', 'min:0'],
            'max_clients' => ['nullable', 'integer', 'min:0'],
            'max_storage_mb' => ['nullable', 'integer', 'min:0'],
            'max_tickets_per_month' => ['nullable', 'integer', 'min:0'],
            'features' => ['nullable', 'array'],
            'status' => ['required', Rule::in(['active', 'inactive', 'archived'])],
            'trial_days' => ['nullable', 'integer', 'min:0'],
            'allow_trial' => ['boolean'],
        ]);
    }
}
