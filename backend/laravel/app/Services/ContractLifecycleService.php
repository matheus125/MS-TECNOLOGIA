<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\ContractStatusHistory;

class ContractLifecycleService
{
    public function markExpired(): int
    {
        $count = 0;
        Contract::where('status', 'active')->whereDate('end_date', '<', now())->chunkById(100, function ($contracts) use (&$count): void {
            foreach ($contracts as $contract) {
                $contract->update(['status' => 'expired']);
                ContractStatusHistory::create(['contract_id' => $contract->id, 'from_status' => 'active', 'to_status' => 'expired', 'reason' => 'Data de término ultrapassada.']);
                $count++;
            }
        });
        return $count;
    }
}
