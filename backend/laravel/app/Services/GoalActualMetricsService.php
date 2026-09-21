<?php

namespace App\Services;

use App\Models\EmployeeTask;
use App\Models\Goal;
use App\Models\Payment;
use App\Models\SupportTicket;
use Illuminate\Support\Carbon;

class GoalActualMetricsService
{
    /**
     * Calcula o actual da meta a partir da fonte oficial do módulo.
     * Metas sem período usam o mês corrente para evitar misturar ciclos.
     */
    public function actual(Goal $goal): array
    {
        $from = $goal->start_date ? Carbon::parse($goal->start_date)->startOfDay() : now()->startOfMonth();
        $to = $goal->end_date ? Carbon::parse($goal->end_date)->endOfDay() : now()->endOfMonth();
        $period = ['from' => $from->toDateString(), 'to' => $to->toDateString()];

        $result = match ($goal->type) {
            'sales', 'financial' => [
                'value' => (float) Payment::query()->where('status', 'confirmed')->whereBetween('payment_date', [$from, $to])->sum('amount'),
                'source' => 'payments.amount',
                'formula' => 'sum(confirmed payments.amount)',
                'states' => ['confirmed'],
            ],
            'support' => [
                'value' => SupportTicket::query()->whereBetween('created_at', [$from, $to])->count(),
                'source' => 'support_tickets.id',
                'formula' => 'count(tickets)',
                'states' => [],
            ],
            'operational' => [
                'value' => EmployeeTask::query()->where('status', 'completed')->whereBetween('updated_at', [$from, $to])->count(),
                'source' => 'employee_tasks.id',
                'formula' => 'count(completed tasks)',
                'states' => ['completed'],
            ],
            default => [
                'value' => null,
                'source' => 'not_available',
                'formula' => 'not_available',
                'states' => ['source_not_available'],
            ],
        };

        return $result + [
            'period' => $period,
            'scope' => ['tenant' => 'current', 'user_id' => $goal->user_id],
            'updated_at' => now()->toISOString(),
        ];
    }
}
