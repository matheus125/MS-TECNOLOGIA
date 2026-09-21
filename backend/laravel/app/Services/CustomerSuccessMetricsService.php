<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Contract;
use App\Models\CustomerSuccessAccount;
use App\Models\Invoice;
use App\Models\ServiceProject;
use App\Models\ServiceRating;
use App\Models\SupportTicket;
use App\Models\SystemSetting;
use Carbon\Carbon;

class CustomerSuccessMetricsService
{
    public function renewalWindows(): array
    {
        $configured = SystemSetting::valueFor('customer_success_renewal_windows', [90, 60, 30]);
        if (is_string($configured)) $configured = array_map('intval', explode(',', $configured));
        $windows = array_values(array_unique(array_filter((array) $configured, fn ($value) => is_numeric($value) && (int) $value > 0)));
        rsort($windows);
        return $windows ?: [90, 60, 30];
    }

    public function account(CustomerSuccessAccount $account): array
    {
        $client = $account->client()->firstOrFail();
        $now = now();
        $tickets = SupportTicket::where('client_id', $client->id);
        $urgent = (clone $tickets)->whereIn('priority', ['urgent', 'critical'])->whereNotIn('status', ['closed', 'resolved', 'cancelled'])->count();
        $slaBreaches = (clone $tickets)->whereIn('sla_status', ['breached', 'violated', 'late'])->count();
        $ratings = ServiceRating::where('client_id', $client->id)->where('rating', '<=', 2)->count();
        $delayedProjects = ServiceProject::where('client_id', $client->id)->whereNotNull('end_date')->whereDate('end_date', '<', $now)->whereNotIn('status', ['completed', 'cancelled', 'closed'])->count();
        $overdue = Invoice::where('client_id', $client->id)->whereDate('due_date', '<', $now)->whereNotIn('status', ['paid', 'settled', 'cancelled'])->count();
        $lastContact = $client->activities()->latest('created_at')->value('created_at');
        $noContact = ! $lastContact || Carbon::parse($lastContact)->lt($now->copy()->subDays(90));
        $renewals = $this->renewalsFor($client->id, $now);
        $signals = [];
        foreach ([
            ['critical_tickets', $urgent, 'critical', 'support_tickets'],
            ['sla_violations', $slaBreaches, 'critical', 'support_tickets'],
            ['negative_ratings', $ratings, 'warning', 'service_ratings'],
            ['delayed_projects', $delayedProjects, 'warning', 'services_projects'],
            ['overdue_invoices', $overdue, 'critical', 'invoices'],
            ['contract_expiring', count($renewals), 'warning', 'contracts'],
            ['no_recent_contact', $noContact ? 1 : 0, 'warning', 'client_activities'],
        ] as [$type, $count, $severity, $source]) {
            if ($count) $signals[] = compact('type', 'count', 'severity', 'source');
        }

        $score = null;
        $classification = $account->manual_health ?: 'manual';
        if ($account->health_mode === 'automated') {
            $deductions = min(30, $overdue * 25) + min(25, $slaBreaches * 15) + min(20, $urgent * 10) + min(20, $ratings * 10) + min(15, $delayedProjects * 10) + min(5, count($renewals) * 5) + ($noContact ? 10 : 0);
            $score = max(0, 100 - $deductions);
            $classification = $score >= 80 ? 'healthy' : ($score >= 50 ? 'attention' : 'risk');
        }

        return [
            'account' => $account->load(['client', 'owner']),
            'health' => [
                'mode' => $account->health_mode,
                'score' => $score,
                'classification' => $classification,
                'period' => ['from' => $now->copy()->subDays(90)->toDateString(), 'to' => $now->toDateString()],
                'sources' => ['tickets', 'sla', 'service_ratings', 'projects', 'invoices', 'contracts', 'client_activities'],
                'weights' => ['overdue_invoices' => 25, 'sla_violations' => 15, 'critical_tickets' => 10, 'negative_ratings' => 10, 'delayed_projects' => 10, 'contract_expiring' => 5, 'no_recent_contact' => 10],
                'formula' => 'max(0, 100 - deductions capped by signal)',
                'updated_at' => $now->toIso8601String(),
            ],
            'signals' => $signals,
            'renewals' => $renewals,
            'churn' => $this->isChurned($client->id),
        ];
    }

    public function renewalsFor(int $clientId, ?Carbon $now = null): array
    {
        $now ??= now();
        $windows = $this->renewalWindows();
        return Contract::where('client_id', $clientId)->whereIn('status', ['active', 'awaiting_acceptance', 'draft'])
            ->whereBetween('end_date', [$now->toDateString(), $now->copy()->addDays(max($windows))->toDateString()])
            ->get(['id', 'client_id', 'contract_number', 'end_date', 'status'])->map(function ($contract) use ($now, $windows): array {
                $days = $now->startOfDay()->diffInDays($contract->end_date, false);
                $window = collect($windows)->sort()->first(fn ($value) => $days <= $value) ?? min($windows);
                return ['contract' => $contract, 'days_to_expiry' => $days, 'window_days' => $window];
            })->values()->all();
    }

    public function isChurned(int $clientId): bool
    {
        $contracts = Contract::where('client_id', $clientId)->get(['status']);
        return $contracts->contains(fn ($contract) => $contract->status === 'cancelled')
            && ! $contracts->contains(fn ($contract) => in_array($contract->status, ['active', 'awaiting_acceptance', 'draft'], true));
    }

    public function dashboard(): array
    {
        $accounts = CustomerSuccessAccount::with(['client', 'owner'])->get();
        $details = $accounts->map(fn ($account) => $this->account($account));
        return [
            'accounts' => $details->values(),
            'renewal_windows' => $this->renewalWindows(),
            'summary' => [
                'total_accounts' => $accounts->count(),
                'at_risk' => $details->filter(fn ($item) => in_array($item['health']['classification'], ['risk', 'attention'], true))->count(),
                'renewals_in_window' => $details->sum(fn ($item) => count($item['renewals'])),
                'churned' => $details->where('churn', true)->count(),
            ],
            'generated_at' => now()->toIso8601String(),
        ];
    }
}
