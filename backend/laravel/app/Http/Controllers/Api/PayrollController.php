<?php

namespace App\Http\Controllers\Api;

use App\Models\Payroll;
use App\Services\PayrollCalculationService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;

class PayrollController extends CrudApiController
{
    protected string $modelClass = Payroll::class;
    protected array $viewRoles = ['admin', 'financeiro', 'funcionario'];
    protected array $storeRoles = ['admin', 'financeiro'];
    protected string $module = 'payrolls';

    public function index(Request $request)
    {
        $this->authorizeRoles($request, $this->viewRoles);
        $query = Payroll::query()->latest();
        if ($request->user()->role === 'funcionario') {
            $query->whereIn('employee_id', Employee::where('user_id', $request->user()->id)->pluck('id'));
        }
        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    protected function rules(Request $request, ?Model $model = null): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'reference_month' => ['required', 'date'],
            'base_salary' => ['required', 'numeric', 'min:0'],
            'benefits_total' => ['nullable', 'numeric', 'min:0'],
            'discounts_total' => ['nullable', 'numeric', 'min:0'],
            'overtime_total' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', Rule::in(['draft', 'approved', 'paid', 'cancelled'])],
        ];
    }

    protected function prepareStoreData(Request $request, array $data): array
    {
        return app(PayrollCalculationService::class)->values((int) $data['employee_id'], $data);
    }

    protected function prepareUpdateData(Request $request, array $data, Model $model): array
    {
        return app(PayrollCalculationService::class)->values((int) ($data['employee_id'] ?? $model->employee_id), $data);
    }

    public function approve(Request $request, Payroll $payroll)
    {
        abort_unless($request->user()->hasRole('admin'), 403, 'Acesso não autorizado.');
        abort_unless($payroll->status === 'draft', 422, 'Somente folhas em rascunho podem ser aprovadas.');
        $payroll->update(['status' => 'approved']);

        return $this->ok($payroll, 'Folha aprovada.');
    }

    public function markPaid(Request $request, Payroll $payroll)
    {
        abort_unless($request->user()->hasRole('admin', 'financeiro'), 403, 'Acesso não autorizado.');
        DB::transaction(function () use ($payroll): void {
            $payroll = Payroll::query()->lockForUpdate()->findOrFail($payroll->id);
            if ($payroll->status === 'paid') return;
            abort_unless($payroll->status === 'approved', 422, 'Somente folhas aprovadas podem ser pagas.');
            $payroll->update(['status' => 'paid', 'paid_at' => now()]);
        });

        return $this->ok($payroll, 'Folha paga.');
    }
}
