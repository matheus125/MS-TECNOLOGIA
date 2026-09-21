<?php

namespace App\Http\Controllers\Api;

use App\Models\CashFlow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CashFlowController extends CrudApiController
{
    protected string $modelClass = CashFlow::class;
    protected array $viewRoles = ['admin', 'financeiro'];
    protected array $storeRoles = ['admin', 'financeiro'];
    protected string $module = 'cash_flow';

    protected function rules(Request $request, ?Model $model = null): array
    {
        return [
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category_id' => ['nullable', 'exists:financial_categories,id'],
            'cost_center_id' => ['nullable', 'exists:cost_centers,id'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'flow_date' => ['required', 'date'],
            'status' => ['nullable', Rule::in(['pending', 'paid', 'cancelled'])],
            'payment_method_id' => ['nullable', 'exists:payment_methods,id'],
            'related_type' => ['nullable', 'string', 'max:255'],
            'related_id' => ['nullable', 'integer'],
        ];
    }

    protected function prepareStoreData(Request $request, array $data): array
    {
        return [...$data, 'created_by' => $request->user()->id];
    }
}

