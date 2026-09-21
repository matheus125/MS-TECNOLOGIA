<?php

namespace App\Services;

use App\Models\Client;
use App\Models\EmployeeTask;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Proposal;
use App\Models\ServiceOrder;
use App\Models\SupportTicket;
use Illuminate\Support\Carbon;

class ProductivityMetricsService
{
    public function summary(?string $from = null, ?string $to = null, ?int $employeeId = null): array
    {
        $start = $from ? Carbon::parse($from)->startOfDay() : now()->startOfMonth();
        $end = $to ? Carbon::parse($to)->endOfDay() : now()->endOfMonth();
        $tasks = EmployeeTask::whereBetween('created_at', [$start, $end])->when($employeeId, fn ($query) => $query->where('employee_id', $employeeId));
        $completed = (clone $tasks)->where('status', 'completed')->count();
        $due = (clone $tasks)->whereNotNull('due_date')->count();
        $onTime = (clone $tasks)->where('status', 'completed')->whereNotNull('due_date')->whereColumn('completed_at', '<=', 'due_date')->count();
        return [
            'period' => ['from' => $start->toDateString(), 'to' => $end->toDateString()],
            'scope' => ['tenant' => 'current', 'employee_id' => $employeeId],
            'chamados_atendidos' => SupportTicket::whereIn('status', ['resolved', 'closed'])->count(),
            'tarefas_concluidas' => $completed,
            'tarefas_atrasadas' => (clone $tasks)->whereDate('due_date', '<', now())->whereNotIn('status', ['completed', 'cancelled'])->count(),
            'taxa_no_prazo' => $due ? round($onTime / $due * 100, 2) : null,
            'lead_time_medio_dias' => (float) ((clone $tasks)->where('status', 'completed')->whereNotNull('completed_at')->get()->avg(fn ($task) => $task->created_at->diffInDays($task->completed_at)) ?? 0),
            'tarefas_bloqueadas' => (clone $tasks)->whereIn('status', ['blocked', 'waiting_third_party'])->count(),
            'os_concluidas' => ServiceOrder::where('status', 'completed')->count(),
            'faturas_recebidas_mes' => Payment::whereMonth('payment_date', now()->month)->sum('amount'),
            'clientes_novos_mes' => Client::whereMonth('created_at', now()->month)->count(),
            'propostas_aprovadas' => Proposal::where('status', 'approved')->count(),
            'primeira_resposta_media_minutos' => 0,
            'resolucao_media_minutos' => 0,
            'receita_pendente' => Invoice::where('status', 'pending')->sum('amount'),
        ];
    }
}
