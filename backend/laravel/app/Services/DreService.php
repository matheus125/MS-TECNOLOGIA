<?php

namespace App\Services;

use App\Models\CashFlow;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Carbon;

class DreService
{
    public function calculate(?string $from = null, ?string $to = null, string $regime = 'accrual'): array
    {
        $fromDate = $from ? Carbon::parse($from)->startOfDay() : now()->startOfMonth();
        $toDate = $to ? Carbon::parse($to)->endOfDay() : now()->endOfMonth();
        abort_unless(in_array($regime, ['accrual', 'cash'], true), 422, 'Regime inválido.');

        $invoiceQuery = Invoice::query()->whereBetween('created_at', [$fromDate, $toDate])->where('status', '!=', 'cancelled');
        $receitaBruta = $regime === 'cash'
            ? Payment::where('status', 'confirmed')->whereNull('reversed_at')->whereBetween('payment_date', [$fromDate->toDateString(), $toDate->toDateString()])->sum('amount')
            : $invoiceQuery->sum('amount');
        $descontos = 0;
        $custos = CashFlow::where('type', 'expense')->whereBetween('flow_date', [$fromDate->toDateString(), $toDate->toDateString()])->sum('amount');
        $despesas = Expense::whereIn('status', ['paid', 'pending'])->whereBetween('due_date', [$fromDate->toDateString(), $toDate->toDateString()])->sum('amount');
        $receitaLiquida = $receitaBruta - $descontos;

        return [
            'receita_bruta' => $receitaBruta,
            'descontos' => $descontos,
            'receita_liquida' => $receitaLiquida,
            'custos_operacionais' => $custos,
            'despesas_operacionais' => $despesas,
            'lucro_operacional' => $receitaLiquida - $custos - $despesas,
            'lucro_liquido' => $receitaLiquida - $custos - $despesas,
            'official' => false,
            'regime' => $regime,
            'period' => ['from' => $fromDate->toDateString(), 'to' => $toDate->toDateString()],
            'formulas' => [
                'receita_bruta' => $regime === 'cash' ? 'pagamentos.confirmed - estornos no período' : 'faturas não canceladas emitidas no período',
                'lucro_operacional' => 'receita_liquida - custos_operacionais - despesas_operacionais',
            ],
        ];
    }
}
