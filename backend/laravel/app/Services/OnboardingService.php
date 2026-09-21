<?php

namespace App\Services;

use App\Models\EmployeeOnboarding;
use App\Models\HrStatusHistory;
use Illuminate\Support\Facades\DB;

class OnboardingService
{
    public function start(EmployeeOnboarding $onboarding, int $userId): EmployeeOnboarding
    {
        return DB::transaction(function () use ($onboarding, $userId): EmployeeOnboarding {
            $onboarding = EmployeeOnboarding::query()->lockForUpdate()->findOrFail($onboarding->id);
            if ($onboarding->status === 'in_progress') return $onboarding;
            if ($onboarding->status !== 'pending') abort(422, 'Admissão não está pendente.');
            $onboarding->update(['status' => 'in_progress', 'started_at' => $onboarding->started_at ?? now()]);
            HrStatusHistory::create(['entity_type' => EmployeeOnboarding::class, 'entity_id' => $onboarding->id, 'old_status' => 'pending', 'new_status' => 'in_progress', 'changed_by' => $userId]);
            return $onboarding->fresh();
        });
    }

    public function complete(EmployeeOnboarding $onboarding, int $userId): EmployeeOnboarding
    {
        return DB::transaction(function () use ($onboarding, $userId): EmployeeOnboarding {
            $onboarding = EmployeeOnboarding::query()->lockForUpdate()->findOrFail($onboarding->id);
            if ($onboarding->status === 'completed') return $onboarding;
            if ($onboarding->status !== 'in_progress') abort(422, 'Admissão precisa estar em andamento.');
            $onboarding->update(['status' => 'completed', 'finished_at' => now()]);
            HrStatusHistory::create(['entity_type' => EmployeeOnboarding::class, 'entity_id' => $onboarding->id, 'old_status' => 'in_progress', 'new_status' => 'completed', 'changed_by' => $userId]);
            return $onboarding->fresh();
        });
    }
}
