<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Subscription;
use App\Models\SupportTicket;
use App\Models\User;

class PlanLimitService
{
    public function usage(int $tenantId): array
    {
        $subscription = Subscription::with('plan')
            ->where('tenant_id', $tenantId)
            ->latest()
            ->first();

        $plan = $subscription?->plan;

        return [
            'plan' => $plan,
            'subscription' => $subscription,
            'users' => User::where('tenant_id', $tenantId)->count(),
            'clients' => Client::where('tenant_id', $tenantId)->count(),
            'tickets_month' => SupportTicket::where('tenant_id', $tenantId)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'limits' => [
                'max_users' => $plan?->max_users,
                'max_clients' => $plan?->max_clients,
                'max_tickets_per_month' => $plan?->max_tickets_per_month,
                'max_storage_mb' => $plan?->max_storage_mb,
            ],
        ];
    }

    public function allowsFeature(int $tenantId, string $feature): bool
    {
        $subscription = Subscription::with('plan')->where('tenant_id', $tenantId)->latest()->first();
        if (! $subscription || ! in_array($subscription->status, ['trial', 'active'], true)) {
            return false;
        }
        $features = $subscription?->plan?->features ?? [];

        return in_array($feature, $features, true);
    }

    public function assertWithinLimit(int $tenantId, string $resource): void
    {
        $subscription = Subscription::with('plan')->where('tenant_id', $tenantId)->latest()->first();
        // Tenants internos/criados antes do módulo SaaS não possuem assinatura.
        // Mantemos o comportamento legado nesses casos e aplicamos os limites
        // somente quando existe uma assinatura gerenciada pelo SaaS.
        if (! $subscription) {
            return;
        }
        abort_unless(in_array($subscription->status, ['trial', 'active'], true), 403, 'A assinatura não está ativa.');
        $plan = $subscription->plan;
        $current = match ($resource) {
            'users' => User::where('tenant_id', $tenantId)->count(),
            'clients' => Client::where('tenant_id', $tenantId)->count(),
            'tickets' => SupportTicket::where('tenant_id', $tenantId)->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
            default => 0,
        };
        $limit = match ($resource) {
            'users' => $plan->max_users,
            'clients' => $plan->max_clients,
            'tickets' => $plan->max_tickets_per_month,
            default => null,
        };
        if ($limit !== null) abort_if($current >= $limit, 422, "Limite do plano atingido para {$resource}.");
    }
}
