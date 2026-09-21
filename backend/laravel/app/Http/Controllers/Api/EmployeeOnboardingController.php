<?php

namespace App\Http\Controllers\Api;

use App\Models\EmployeeOnboarding;
use App\Services\OnboardingService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeOnboardingController extends CrudApiController
{
    protected string $modelClass = EmployeeOnboarding::class;
    protected array $viewRoles = ['admin'];
    protected array $storeRoles = ['admin'];
    protected string $module = 'employee_onboardings';

    protected function rules(Request $request, ?Model $model = null): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'checklist' => ['nullable', 'array'],
            'status' => ['nullable', Rule::in(['pending', 'in_progress', 'completed', 'cancelled'])],
        ];
    }

    public function start(Request $request, EmployeeOnboarding $employeeOnboarding, OnboardingService $service)
    {
        abort_unless($request->user()->hasRole('admin', 'rh'), 403, 'Acesso não autorizado.');
        return $this->ok($service->start($employeeOnboarding, $request->user()->id), 'Admissão iniciada.');
    }

    public function complete(Request $request, EmployeeOnboarding $employeeOnboarding, OnboardingService $service)
    {
        abort_unless($request->user()->hasRole('admin', 'rh'), 403, 'Acesso não autorizado.');
        return $this->ok($service->complete($employeeOnboarding, $request->user()->id), 'Admissão concluída.');
    }
}
