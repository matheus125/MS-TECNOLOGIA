<?php

namespace App\Http\Controllers\Api;

use App\Models\Employee;
use App\Models\TimeEntry;
use App\Services\TimeTrackingService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TimeEntryController extends ApiController
{
    public function __construct(private readonly TimeTrackingService $timeTracking)
    {
    }

    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'funcionario'), 403, 'Acesso não autorizado.');
        $query = TimeEntry::query()->latest();

        if ($request->user()->role === 'funcionario') {
            $query->whereIn('employee_id', Employee::where('user_id', $request->user()->id)->pluck('id'));
        }

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'funcionario'), 403, 'Acesso não autorizado.');
        $data = $request->validate([
            'employee_id' => ['nullable', 'exists:employees,id'],
            'type' => ['required', Rule::in(['check_in', 'break_start', 'break_end', 'check_out'])],
            'entry_at' => ['nullable', 'date'],
            'source' => ['nullable', Rule::in(['web', 'mobile', 'manual'])],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->user()->role === 'funcionario') {
            $ownEmployeeId = Employee::where('user_id', $request->user()->id)->value('id');
            abort_if(! $ownEmployeeId, 403, 'Funcionário não vinculado a uma identidade de acesso.');
            abort_if(($data['employee_id'] ?? null) && (int) $data['employee_id'] !== (int) $ownEmployeeId, 403, 'Acesso não autorizado.');
            $data['employee_id'] = $ownEmployeeId;
        } else {
            abort_unless($data['employee_id'], 422, 'employee_id é obrigatório para registros administrativos.');
        }

        return $this->created($this->timeTracking->register([
            ...$data,
            'ip_address' => $request->ip(),
            'device_info' => $request->userAgent(),
        ]), 'Ponto registrado.');
    }
}
