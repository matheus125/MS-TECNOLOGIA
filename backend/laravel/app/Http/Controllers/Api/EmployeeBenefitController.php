<?php

namespace App\Http\Controllers\Api;

use App\Models\EmployeeBenefit;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeBenefitController extends CrudApiController
{
    protected string $modelClass = EmployeeBenefit::class;
    protected array $viewRoles = ['admin', 'funcionario'];
    protected array $storeRoles = ['admin'];
    protected string $module = 'employee_benefits';

    public function index(Request $request)
    {
        $this->authorizeRoles($request, $this->viewRoles);
        $query = EmployeeBenefit::query()->latest();
        if ($request->user()->role === 'funcionario') {
            $query->whereIn('employee_id', Employee::where('user_id', $request->user()->id)->pluck('id'));
        }
        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }
}
