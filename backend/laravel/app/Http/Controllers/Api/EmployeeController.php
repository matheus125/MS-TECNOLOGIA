<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Employee\EmployeeRequest;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class EmployeeController extends ApiController
{
    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'rh', 'funcionario'), 403, 'Acesso não autorizado.');
        $query = Employee::query()->with('user')->latest();

        if ($request->user()->role === 'funcionario') {
            $query->where('user_id', $request->user()->id);
        }

        $query->when($request->filled('q'), function ($query) use ($request): void {
            $term = '%'.$request->string('q')->toString().'%';
            $query->where(fn ($query) => $query
                ->where('name', 'like', $term)
                ->orWhere('email', 'like', $term)
                ->orWhere('document', 'like', $term)
                ->orWhere('position', 'like', $term)
                ->orWhere('department', 'like', $term));
        });
        $query->when($request->filled('department'), fn ($query) => $query->where('department', $request->string('department')));
        $query->when($request->filled('position'), fn ($query) => $query->where('position', $request->string('position')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(EmployeeRequest $request)
    {
        $employee = DB::transaction(function () use ($request): Employee {
            $data = $request->validated();
            $data['employee_code'] ??= $this->nextCode();
            return Employee::create($data);
        });

        Log::info('Funcionário criado.', ['employee_id' => $employee->id, 'user_id' => $request->user()->id]);

        return $this->created($employee);
    }

    public function show(Request $request, Employee $employee)
    {
        $this->authorizeEmployee($request, $employee);

        return $this->ok($employee->load('tasks'));
    }

    public function update(EmployeeRequest $request, Employee $employee)
    {
        $this->authorizeEmployee($request, $employee);
        $employee->update($request->validated());

        return $this->ok($employee, 'Funcionário atualizado com sucesso.');
    }

    public function destroy(Employee $employee)
    {
        abort_unless(request()->user()->hasRole('admin', 'rh'), 403, 'Acesso não autorizado.');
        $employee->user?->tokens()->delete();
        $employee->user?->update(['status' => 'inactive']);
        $employee->update(['status' => 'inactive']);

        return $this->ok($employee, 'Funcionário inativado com sucesso.');
    }

    private function authorizeEmployee(Request $request, Employee $employee): void
    {
        abort_if($request->user()->role === 'funcionario' && $employee->user_id !== $request->user()->id, 403, 'Acesso não autorizado.');
    }

    private function nextCode(): string
    {
        $year = now()->format('Y');
        $next = ((int) Employee::withoutGlobalScopes()->where('employee_code', 'like', 'FUN-'.$year.'-%')->count()) + 1;
        return 'FUN-'.$year.'-'.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
