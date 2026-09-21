<?php

namespace App\Http\Controllers\Api;

use App\Services\ProductivityMetricsService;
use App\Models\Employee;
use Illuminate\Http\Request;

class ProductivityDashboardController extends ApiController
{
    public function __construct(private readonly ProductivityMetricsService $metrics)
    {
    }

    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte', 'funcionario'), 403, 'Acesso não autorizado.');

        $request->validate(['date_from' => ['nullable', 'date'], 'date_to' => ['nullable', 'date'], 'employee_id' => ['nullable', 'exists:employees,id']]);
        $employeeId = $request->integer('employee_id') ?: null;
        if ($request->user()->role === 'funcionario') {
            $employeeId = Employee::where('user_id', $request->user()->id)->value('id');
        }
        return $this->ok($this->metrics->summary($request->input('date_from'), $request->input('date_to'), $employeeId));
    }
}
