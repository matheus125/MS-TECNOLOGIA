<?php

namespace App\Http\Controllers\Api;

use App\Models\Employee;
use App\Models\EmployeeBenefit;
use App\Models\EmployeeOffboarding;
use App\Models\EmployeeOnboarding;
use App\Models\Payroll;
use App\Models\TimeEntry;
use App\Models\Vacation;
use Illuminate\Http\Request;

class HrDashboardController extends ApiController
{
    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole('admin'), 403, 'Acesso não autorizado.');

        return $this->ok([
            'funcionarios_ativos' => Employee::where('status', 'active')->count(),
            'funcionarios_inativos' => Employee::where('status', 'inactive')->count(),
            'pontos_do_dia' => TimeEntry::whereDate('entry_at', today())->count(),
            'atrasos' => 0,
            'faltas' => 0,
            'ferias_em_andamento' => Vacation::where('status', 'approved')->whereDate('start_date', '<=', today())->whereDate('end_date', '>=', today())->count(),
            'folhas_pendentes' => Payroll::whereIn('status', ['draft', 'approved'])->count(),
            'beneficios_ativos' => EmployeeBenefit::where('status', 'active')->count(),
            'onboardings_pendentes' => EmployeeOnboarding::whereIn('status', ['pending', 'in_progress'])->count(),
            'offboardings_pendentes' => EmployeeOffboarding::whereIn('status', ['pending', 'in_progress'])->count(),
        ]);
    }
}

