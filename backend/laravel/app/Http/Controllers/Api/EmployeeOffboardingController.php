<?php

namespace App\Http\Controllers\Api;

use App\Models\EmployeeOffboarding;
use App\Services\OffboardingService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeOffboardingController extends CrudApiController
{
    protected string $modelClass = EmployeeOffboarding::class;
    protected array $viewRoles = ['admin'];
    protected array $storeRoles = ['admin'];
    protected string $module = 'employee_offboardings';

    protected function rules(Request $request, ?Model $model = null): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'reason' => ['nullable', 'string', 'max:255'],
            'checklist' => ['nullable', 'array'],
            'status' => ['nullable', Rule::in(['pending', 'in_progress', 'completed', 'cancelled'])],
        ];
    }

    public function start(Request $request, EmployeeOffboarding $employeeOffboarding, OffboardingService $service)
    {
        abort_unless($request->user()->hasRole('admin', 'rh'), 403, 'Acesso não autorizado.');
        return $this->ok($service->start($employeeOffboarding, $request->user()->id), 'Desligamento iniciado.');
    }

    public function complete(Request $request, EmployeeOffboarding $employeeOffboarding, OffboardingService $service)
    {
        abort_unless($request->user()->hasRole('admin', 'rh'), 403, 'Acesso não autorizado.');
        return $this->ok($service->complete($employeeOffboarding, $request->user()->id), 'Desligamento concluído.');
    }
}
