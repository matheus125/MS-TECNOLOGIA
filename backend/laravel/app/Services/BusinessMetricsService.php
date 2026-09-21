<?php

namespace App\Services;

use App\Models\CashFlow;
use App\Models\Client;
use App\Models\Commission;
use App\Models\Expense;
use App\Models\Goal;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\SupportTicket;

class BusinessMetricsService
{
    public function summary(): array
    {
        $income = CashFlow::where('type', 'income')->where('status', 'paid')->sum('amount');
        $expense = Expense::where('status', 'paid')->sum('amount');

        return [
            'receita_mensal' => CashFlow::where('type', 'income')->whereMonth('flow_date', now()->month)->sum('amount'),
            'despesa_mensal' => Expense::whereMonth('due_date', now()->month)->sum('amount'),
            'lucro_liquido' => $income - $expense,
            'contas_receber' => Invoice::where('status', 'pending')->sum('amount'),
            'contas_pagar' => Expense::where('status', 'pending')->sum('amount'),
            'faturas_vencidas' => Invoice::where('status', 'overdue')->count(),
            'clientes_novos' => Client::whereMonth('created_at', now()->month)->count(),
            'taxa_conversao_leads' => Lead::count() ? round((Lead::where('status', 'converted')->count() / Lead::count()) * 100, 2) : 0,
            'chamados_resolvidos' => SupportTicket::whereIn('status', ['resolved', 'closed'])->count(),
            'comissoes_pendentes' => Commission::where('status', 'pending')->sum('commission_value'),
            'metas_em_andamento' => Goal::where('status', 'active')->count(),
        ];
    }
}

