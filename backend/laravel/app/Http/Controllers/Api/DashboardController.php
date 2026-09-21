<?php

namespace App\Http\Controllers\Api;

use App\Models\BackupLog;
use App\Models\Client;
use App\Models\ClientPipeline;
use App\Models\Contract;
use App\Models\Document;
use App\Models\Employee;
use App\Models\EmployeeTask;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\RecurringService;
use App\Models\ServiceProject;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\DashboardMetricsService;

class DashboardController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        return $this->ok([
            'system' => 'MS Soluções em Tecnologia',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'summary' => $this->summaryFor($user),
            'kpis' => app(DashboardMetricsService::class)->calculate($request->input('date_from'), $request->input('date_to')),
            'latest' => $this->latestFor($user),
        ], 'Dashboard carregado com sucesso.');
    }

    public function reports(Request $request): JsonResponse
    {
        $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
            'status' => ['nullable', 'string', 'max:80'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'employee_id' => ['nullable', 'exists:employees,id'],
        ]);

        $dateFrom = $request->date('date_from')?->startOfDay();
        $dateTo = $request->date('date_to')?->endOfDay();
        $scope = function ($query, string $column = 'created_at') use ($dateFrom, $dateTo) {
            return $query->when($dateFrom, fn ($q) => $q->where($column, '>=', $dateFrom))->when($dateTo, fn ($q) => $q->where($column, '<=', $dateTo));
        };
        $clients = $scope(Client::query())->when($request->filled('client_id'), fn ($q) => $q->whereKey($request->integer('client_id')));
        $tickets = $scope(SupportTicket::query())->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')));
        $invoices = $scope(Invoice::query());
        $payments = $scope(Payment::query(), 'payment_date');
        $tasks = $scope(EmployeeTask::query())->when($request->filled('employee_id'), fn ($q) => $q->where('employee_id', $request->integer('employee_id')));

        return $this->ok([
            'kpis' => app(DashboardMetricsService::class)->calculate($request->input('date_from'), $request->input('date_to')),
            'clientes' => [
                'ativos' => (clone $clients)->where('status', 'active')->count(), 'inativos' => (clone $clients)->where('status', 'inactive')->count(), 'bloqueados' => (clone $clients)->where('status', 'blocked')->count(),
            ],
            'chamados_por_status' => (clone $tickets)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
            'chamados_por_prioridade' => (clone $tickets)
                ->selectRaw('priority, count(*) as total')
                ->groupBy('priority')
                ->pluck('total', 'priority'),
            'faturas' => [
                'pendentes' => (clone $invoices)->where('status', 'pending')->count(), 'vencidas' => (clone $invoices)->where('status', 'overdue')->count(), 'total_em_aberto' => (float) (clone $invoices)->whereIn('status', ['pending', 'overdue'])->sum('amount'),
            ],
            'pagamentos_por_periodo' => (float) (clone $payments)->where('status', 'confirmed')->sum('amount'),
            'tarefas_por_status' => (clone $tasks)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ], 'Relatórios carregados com sucesso.');
    }

    private function summaryFor(User $user): array
    {
        return match ($user->role) {
            'admin' => [
                'clientes_ativos' => Client::where('status', 'active')->count(),
                'clientes_inativos' => Client::where('status', 'inactive')->count(),
                'total_clientes' => Client::count(),
                'total_usuarios' => User::count(),
                'total_funcionarios' => Employee::count(),
                'servicos_ativos' => ServiceProject::where('status', 'active')->count(),
                'contratos_vencendo' => Contract::whereIn('status', ['active', 'draft'])->whereBetween('end_date', [now(), now()->addDays(30)])->count(),
                'chamados_abertos' => SupportTicket::whereIn('status', ['open', 'in_progress', 'waiting_client'])->count(),
                'chamados_urgentes' => SupportTicket::where('priority', 'urgent')->whereNotIn('status', ['closed', 'cancelled'])->count(),
                'faturas_pendentes' => Invoice::where('status', 'pending')->count(),
                'faturas_vencidas' => Invoice::where('status', 'overdue')->count(),
                'receita_mes' => (float) Payment::where('status', 'confirmed')->whereBetween('payment_date', [now()->startOfMonth(), now()->endOfMonth()])->sum('amount'),
                'total_em_aberto' => (float) Invoice::whereIn('status', ['pending', 'overdue'])->sum('amount'),
                'tarefas_vencidas' => EmployeeTask::whereDate('due_date', '<', now())->whereNotIn('status', ['completed', 'cancelled'])->count(),
                'backups_recentes' => BackupLog::where('created_at', '>=', now()->subDays(7))->count(),
                'oportunidades_abertas' => ClientPipeline::where('status', 'open')->count(),
                'valor_pipeline_aberto' => (float) ClientPipeline::where('status', 'open')->sum('estimated_value'),
            ],
            'cliente' => $this->clientSummary($user),
            'suporte' => [
                'chamados_abertos' => SupportTicket::where('status', 'open')->count(),
                'chamados_atribuidos' => SupportTicket::where('assigned_to', $user->id)->count(),
                'chamados_urgentes' => SupportTicket::where('priority', 'urgent')->whereNotIn('status', ['closed', 'cancelled'])->count(),
                'chamados_aguardando_cliente' => SupportTicket::where('status', 'waiting_client')->count(),
                'chamados_sla_warning' => SupportTicket::where('sla_status', 'warning')->count(),
                'chamados_sla_atrasados' => SupportTicket::where('sla_status', 'late')->count(),
            ],
            'financeiro' => [
                'faturas_pendentes' => Invoice::where('status', 'pending')->count(),
                'faturas_pagas' => Invoice::where('status', 'paid')->count(),
                'faturas_vencidas' => Invoice::where('status', 'overdue')->count(),
                'total_recebido' => (float) Invoice::where('status', 'paid')->sum('amount'),
                'total_em_aberto' => (float) Invoice::whereIn('status', ['pending', 'overdue'])->sum('amount'),
            ],
            'funcionario' => $this->employeeSummary($user),
            default => [],
        };
    }

    private function clientSummary(User $user): array
    {
        $clientIds = Client::where('user_id', $user->id)->pluck('id');

        return [
            'meus_chamados_abertos' => SupportTicket::whereIn('client_id', $clientIds)->whereIn('status', ['open', 'in_progress', 'waiting_client'])->count(),
            'meus_chamados_resolvidos' => SupportTicket::whereIn('client_id', $clientIds)->whereIn('status', ['resolved', 'closed'])->count(),
            'minhas_faturas_pendentes' => Invoice::whereIn('client_id', $clientIds)->where('status', 'pending')->count(),
            'minhas_faturas_vencidas' => Invoice::whereIn('client_id', $clientIds)->where('status', 'overdue')->count(),
            'meus_servicos_ativos' => ServiceProject::whereIn('client_id', $clientIds)->where('status', 'active')->count(),
            'meus_servicos' => ServiceProject::whereIn('client_id', $clientIds)->count(),
            'meus_contratos_ativos' => Contract::whereIn('client_id', $clientIds)->where('status', 'active')->count(),
            'meus_documentos' => Document::whereIn('client_id', $clientIds)->where('visibility', 'client')->count(),
            'meus_servicos_recorrentes' => RecurringService::whereIn('client_id', $clientIds)->where('status', 'active')->count(),
        ];
    }

    private function employeeSummary(User $user): array
    {
        $employeeIds = Employee::where('user_id', $user->id)->pluck('id');

        return [
            'minhas_tarefas_pendentes' => EmployeeTask::whereIn('employee_id', $employeeIds)->where('status', 'pending')->count(),
            'minhas_tarefas_em_andamento' => EmployeeTask::whereIn('employee_id', $employeeIds)->where('status', 'in_progress')->count(),
            'tarefas_vencidas' => EmployeeTask::whereIn('employee_id', $employeeIds)->whereDate('due_date', '<', now())->whereNotIn('status', ['completed', 'cancelled'])->count(),
            'meus_chamados_atribuidos' => SupportTicket::where('assigned_to', $user->id)->count(),
            'comunicados_recentes' => 0,
        ];
    }

    private function latestFor(User $user): array
    {
        return match ($user->role) {
            'cliente' => [
                'chamados' => SupportTicket::whereIn('client_id', Client::where('user_id', $user->id)->pluck('id'))->latest()->limit(5)->get(),
                'faturas' => Invoice::whereIn('client_id', Client::where('user_id', $user->id)->pluck('id'))->latest()->limit(5)->get(),
                'documentos' => Document::whereIn('client_id', Client::where('user_id', $user->id)->pluck('id'))->where('visibility', 'client')->latest()->limit(5)->get(),
                'notificacoes' => Notification::where('user_id', $user->id)->latest()->limit(5)->get(),
            ],
            'admin' => [
                'charts' => $this->adminCharts(),
                'backups' => BackupLog::latest()->limit(5)->get(),
            ],
            'suporte' => [
                'chamados' => SupportTicket::with('client')->latest()->limit(5)->get(),
            ],
            'financeiro' => [
                'pagamentos' => Payment::with(['client', 'invoice'])->latest()->limit(5)->get(),
            ],
            default => [],
        };
    }

    private function adminCharts(): array
    {
        return [
            'chamados_por_status' => SupportTicket::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'faturas_por_status' => Invoice::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'clientes_por_status' => Client::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'receita_mensal' => Payment::where('status', 'confirmed')
                ->whereDate('payment_date', '>=', now()->subMonths(5)->startOfMonth())
                ->get()
                ->groupBy(fn (Payment $payment) => $payment->payment_date?->format('Y-m') ?? 'sem-data')
                ->map(fn ($payments) => (float) $payments->sum('amount')),
        ];
    }

    private function paymentsTotal(Request $request): float
    {
        $query = Payment::query()->where('status', 'confirmed');

        $query->when($request->filled('date_from'), fn ($query) => $query->whereDate('payment_date', '>=', $request->date('date_from')));
        $query->when($request->filled('date_to'), fn ($query) => $query->whereDate('payment_date', '<=', $request->date('date_to')));

        return (float) $query->sum('amount');
    }
}
