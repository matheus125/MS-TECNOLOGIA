<?php

namespace App\Http\Controllers\Api;

use App\Models\Commission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommissionController extends CrudApiController
{
    protected string $modelClass = Commission::class;
    protected array $viewRoles = ['admin', 'financeiro', 'funcionario'];
    protected array $storeRoles = ['admin', 'financeiro'];
    protected string $module = 'commissions';

    protected function rules(Request $request, ?Model $model = null): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'related_type' => ['nullable', 'string', 'max:255'],
            'related_id' => ['nullable', 'integer'],
            'description' => ['required', 'string', 'max:255'],
            'base_value' => ['required', 'numeric', 'min:0'],
            'percentage' => ['required', 'numeric', 'min:0'],
            'commission_value' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', Rule::in(['pending', 'approved', 'paid', 'cancelled'])],
        ];
    }

    protected function prepareStoreData(Request $request, array $data): array
    {
        $data['commission_value'] ??= round(((float) $data['base_value'] * (float) $data['percentage']) / 100, 2);

        return $data;
    }

    public function approve(Request $request, Commission $commission)
    {
        abort_unless($request->user()->hasRole('admin', 'financeiro'), 403, 'Acesso não autorizado.');
        $commission->update(['status' => 'approved']);

        return $this->ok($commission, 'Comissão aprovada.');
    }

    public function markPaid(Request $request, Commission $commission)
    {
        abort_unless($request->user()->hasRole('admin', 'financeiro'), 403, 'Acesso não autorizado.');
        $commission->update(['status' => 'paid', 'paid_at' => now()]);

        return $this->ok($commission, 'Comissão paga.');
    }
}

