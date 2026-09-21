<?php

namespace App\Services;

use App\Models\Vacation;
use App\Models\HrStatusHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VacationService
{
    public function approve(Vacation $vacation, int $userId): Vacation
    {
        return DB::transaction(function () use ($vacation, $userId): Vacation {
            $vacation = Vacation::query()->lockForUpdate()->findOrFail($vacation->id);
            if ($vacation->status === 'approved') {
                return $vacation;
            }
            if ($vacation->status !== 'requested') {
                throw ValidationException::withMessages(['status' => 'Somente férias solicitadas podem ser aprovadas.']);
            }
            $old = $vacation->status;
            $vacation->update(['status' => 'approved', 'approved_by' => $userId, 'approved_at' => now()]);
            HrStatusHistory::create(['entity_type' => Vacation::class, 'entity_id' => $vacation->id, 'old_status' => $old, 'new_status' => 'approved', 'changed_by' => $userId]);
            return $vacation->fresh();
        });
    }

    public function cancel(Vacation $vacation, int $userId): Vacation
    {
        return DB::transaction(function () use ($vacation, $userId): Vacation {
            $vacation = Vacation::query()->lockForUpdate()->findOrFail($vacation->id);
            if ($vacation->status === 'cancelled') return $vacation;
            if (! in_array($vacation->status, ['requested', 'approved'], true)) {
                throw ValidationException::withMessages(['status' => 'Férias não podem ser canceladas neste estado.']);
            }
            $old = $vacation->status;
            $vacation->update(['status' => 'cancelled']);
            HrStatusHistory::create(['entity_type' => Vacation::class, 'entity_id' => $vacation->id, 'old_status' => $old, 'new_status' => 'cancelled', 'changed_by' => $userId]);
            return $vacation->fresh();
        });
    }
}
