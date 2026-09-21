<?php

namespace App\Http\Controllers\Api;

use App\Models\WorkShift;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Employee;

class WorkShiftController extends CrudApiController
{
    protected string $modelClass = WorkShift::class;
    protected array $viewRoles = ['admin', 'funcionario'];
    protected array $storeRoles = ['admin'];
    protected string $module = 'work_shifts';

    public function index(Request $request)
    {
        $this->authorizeRoles($request, $this->viewRoles);
        $query = WorkShift::query()->latest();
        if ($request->user()->role === 'funcionario') {
            $query->whereIn('employee_id', Employee::where('user_id', $request->user()->id)->pluck('id'));
        }
        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    protected function rules(Request $request, ?Model $model = null): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'title' => ['required', 'string', 'max:255'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'break_minutes' => ['nullable', 'integer', 'min:0'],
            'days_of_week' => ['nullable'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ];
    }
}
