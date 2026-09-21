<?php

namespace App\Http\Controllers\Api;

use App\Models\CashFlow;
use App\Models\Expense;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class ExpenseController extends CrudApiController
{
    protected string $modelClass = Expense::class;
    protected array $viewRoles = ['admin', 'financeiro'];
    protected array $storeRoles = ['admin', 'financeiro'];
    protected string $module = 'expenses';

    protected function rules(Request $request, ?Model $model = null): array
    {
        return [
            'supplier_name' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:financial_categories,id'],
            'cost_center_id' => ['nullable', 'exists:cost_centers,id'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'due_date' => ['required', 'date'],
            'status' => ['nullable', Rule::in(['pending', 'paid', 'overdue', 'cancelled'])],
            'payment_method_id' => ['nullable', 'exists:payment_methods,id'],
        ];
    }

    protected function prepareStoreData(Request $request, array $data): array
    {
        return [...$data, 'created_by' => $request->user()->id];
    }

    public function markPaid(Request $request, Expense $expense)
    {
        abort_unless($request->user()->hasRole('admin', 'financeiro'), 403, 'Acesso não autorizado.');
        DB::transaction(function () use ($expense, $request): void {
            $expense = Expense::query()->lockForUpdate()->findOrFail($expense->id);
            if ($expense->status === 'paid') {
                return;
            }
            $expense->update(['status' => 'paid', 'paid_at' => now()]);
            CashFlow::firstOrCreate(
                ['related_type' => Expense::class, 'related_id' => $expense->id, 'type' => 'expense'],
                [
                    'tenant_id' => $expense->tenant_id,
                    'category_id' => $expense->category_id,
                    'cost_center_id' => $expense->cost_center_id,
                    'description' => $expense->description,
                    'amount' => $expense->amount,
                    'flow_date' => today(),
                    'status' => 'paid',
                    'payment_method_id' => $expense->payment_method_id,
                    'created_by' => $request->user()->id,
                ],
            );
        });

        return $this->ok($expense, 'Despesa marcada como paga.');
    }
}
