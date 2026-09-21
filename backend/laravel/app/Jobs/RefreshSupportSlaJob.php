<?php

namespace App\Jobs;

use App\Services\SupportSlaService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RefreshSupportSlaJob implements ShouldQueue
{
    use Queueable;

    public function handle(SupportSlaService $sla): void
    {
        $sla->refreshOpenTickets();
    }
}
