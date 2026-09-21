<?php

namespace App\Jobs;

use App\Services\ContractLifecycleService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ExpireContractsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, SerializesModels;
    public function handle(ContractLifecycleService $service): void { $service->markExpired(); }
}
