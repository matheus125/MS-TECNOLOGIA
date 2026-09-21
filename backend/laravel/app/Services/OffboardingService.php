<?php

namespace App\Services;

use App\Models\EmployeeOffboarding;
use App\Models\Employee;
use App\Models\EmployeeTask;
use App\Models\ServiceOrder;
use App\Models\ServiceProject;
use App\Models\Appointment;
use App\Models\UserSession;
use App\Models\HrStatusHistory;
use Illuminate\Support\Facades\DB;

class OffboardingService
{
    public function start(EmployeeOffboarding $offboarding, int $userId): EmployeeOffboarding
    {
        return DB::transaction(function () use ($offboarding, $userId): EmployeeOffboarding {
            $offboarding = EmployeeOffboarding::query()->lockForUpdate()->findOrFail($offboarding->id);
            if ($offboarding->status === 'completed') return $offboarding;
            $employee = Employee::query()->lockForUpdate()->findOrFail($offboarding->employee_id);
            $old = $offboarding->status;
            $offboarding->update(['status' => 'in_progress', 'started_at' => $offboarding->started_at ?? now()]);
            $employee->update(['status' => 'inactive', 'termination_date' => $employee->termination_date ?? today()]);
            if ($employee->user) {
                $employee->user->tokens()->delete();
                UserSession::where('user_id', $employee->user_id)->whereNull('revoked_at')->update(['revoked_at' => now()]);
                $employee->user->update(['status' => 'inactive']);
            }
            EmployeeTask::where('employee_id', $employee->id)->whereNotIn('status', ['completed', 'cancelled'])->update(['employee_id' => null]);
            ServiceOrder::where('employee_id', $employee->id)->whereNotIn('status', ['completed', 'cancelled', 'accepted'])->update(['employee_id' => null]);
            ServiceProject::where('responsible_employee_id', $employee->id)->whereNotIn('status', ['completed', 'cancelled'])->update(['responsible_employee_id' => null]);
            Appointment::where('employee_id', $employee->id)->whereNotIn('status', ['completed', 'cancelled'])->update(['employee_id' => null]);
            HrStatusHistory::create(['entity_type' => EmployeeOffboarding::class, 'entity_id' => $offboarding->id, 'old_status' => $old, 'new_status' => 'in_progress', 'changed_by' => $userId]);
            return $offboarding->fresh();
        });
    }

    public function complete(EmployeeOffboarding $offboarding, int $userId): EmployeeOffboarding
    {
        return DB::transaction(function () use ($offboarding, $userId): EmployeeOffboarding {
            $offboarding = EmployeeOffboarding::query()->lockForUpdate()->findOrFail($offboarding->id);
            if ($offboarding->status === 'completed') return $offboarding;
            if ($offboarding->status !== 'in_progress') abort(422, 'Desligamento precisa estar em andamento.');
            $old = $offboarding->status;
            $offboarding->update(['status' => 'completed', 'finished_at' => now()]);
            HrStatusHistory::create(['entity_type' => EmployeeOffboarding::class, 'entity_id' => $offboarding->id, 'old_status' => $old, 'new_status' => 'completed', 'changed_by' => $userId]);
            return $offboarding->fresh();
        });
    }
}
