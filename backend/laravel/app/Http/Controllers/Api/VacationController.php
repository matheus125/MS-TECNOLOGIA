<?php

namespace App\Http\Controllers\Api;

use App\Models\Vacation;
use App\Services\VacationService;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class VacationController extends CrudApiController
{
    protected string $modelClass = Vacation::class;
    protected array $viewRoles = ['admin', 'rh', 'funcionario'];
    protected array $storeRoles = ['admin', 'rh', 'funcionario'];
    protected string $module = 'vacations';

    protected function rules(Request $request, ?Model $model = null): array
    {
        return [
            'employee_id' => ['nullable', 'exists:employees,id'],
            'start_date' => [
                'required',
                'date',
                function (string $attribute, mixed $value, \Closure $fail) use ($request, $model): void {
                    $employeeId = $request->input('employee_id', $model?->employee_id);
                    $endDate = $request->input('end_date', $model?->end_date?->toDateString());
                    if (! $employeeId || ! $endDate) return;
                    $overlap = Vacation::query()
                        ->where('employee_id', $employeeId)
                        ->whereIn('status', ['requested', 'approved'])
                        ->when($model, fn ($query) => $query->whereKey('<>', $model->getKey()))
                        ->whereDate('start_date', '<=', $endDate)
                        ->whereDate('end_date', '>=', $value)
                        ->exists();
                    if ($overlap) $fail('O período se sobrepõe a outra solicitação de férias pendente ou aprovada.');
                },
            ],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'days' => ['nullable', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
            'status' => ['nullable', Rule::in(['requested', 'approved', 'rejected', 'cancelled'])],
        ];
    }

    protected function prepareStoreData(Request $request, array $data): array
    {
        if ($request->user()->role === 'funcionario') {
            $ownEmployeeId = Employee::where('user_id', $request->user()->id)->value('id');
            abort_if(! $ownEmployeeId, 403, 'Funcionário não vinculado.');
            abort_if(($data['employee_id'] ?? null) && (int) $data['employee_id'] !== (int) $ownEmployeeId, 403, 'Acesso não autorizado.');
            $data['employee_id'] = $ownEmployeeId;
        }
        abort_unless($data['employee_id'] ?? null, 422, 'employee_id é obrigatório.');
        $data['days'] ??= now()->parse($data['start_date'])->diffInDays(now()->parse($data['end_date'])) + 1;
        $overlap = Vacation::query()
            ->where('employee_id', $data['employee_id'])
            ->whereIn('status', ['requested', 'approved'])
            ->whereDate('start_date', '<=', $data['end_date'])
            ->whereDate('end_date', '>=', $data['start_date'])
            ->exists();
        abort_if($overlap, 422, 'O período se sobrepõe a outra solicitação de férias pendente ou aprovada.');
        $data['status'] = 'requested';
        return $data;
    }

    public function index(Request $request)
    {
        $this->authorizeRoles($request, $this->viewRoles);
        $query = Vacation::query()->latest();
        if ($request->user()->role === 'funcionario') {
            $query->whereIn('employee_id', Employee::where('user_id', $request->user()->id)->pluck('id'));
        }
        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function approve(Request $request, Vacation $vacation, VacationService $service)
    {
        abort_unless($request->user()->hasRole('admin', 'rh'), 403, 'Acesso não autorizado.');

        return $this->ok($service->approve($vacation, $request->user()->id), 'Férias aprovadas.');
    }

    public function update(Request $request, int|string $id)
    {
        $this->authorizeRoles($request, $this->storeRoles);
        $vacation = Vacation::findOrFail($id);
        if ($request->user()->role === 'funcionario') {
            abort_unless(Employee::where('user_id', $request->user()->id)->whereKey($vacation->employee_id)->exists(), 403, 'Acesso não autorizado.');
            abort_unless($vacation->status === 'requested', 422, 'Somente solicitações pendentes podem ser alteradas.');
        }
        $data = $request->validate($this->rules($request, $vacation));
        unset($data['status'], $data['employee_id']);
        $vacation->update($data);
        return $this->ok($vacation->fresh(), 'Solicitação de férias atualizada.');
    }

    public function reject(Request $request, Vacation $vacation)
    {
        abort_unless($request->user()->hasRole('admin', 'rh'), 403, 'Acesso não autorizado.');
        abort_unless($vacation->status === 'requested', 422, 'Somente férias solicitadas podem ser rejeitadas.');
        $vacation->update(['status' => 'rejected']);

        return $this->ok($vacation, 'Férias rejeitadas.');
    }

    public function cancel(Request $request, Vacation $vacation, VacationService $service)
    {
        abort_unless($request->user()->hasRole('admin', 'rh', 'funcionario'), 403, 'Acesso não autorizado.');
        if ($request->user()->role === 'funcionario') {
            abort_unless(Employee::where('user_id', $request->user()->id)->whereKey($vacation->employee_id)->exists(), 403, 'Acesso não autorizado.');
        }
        return $this->ok($service->cancel($vacation, $request->user()->id), 'Férias canceladas.');
    }
}
