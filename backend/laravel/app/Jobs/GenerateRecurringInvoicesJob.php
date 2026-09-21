<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Services\RecurringInvoiceService;

class GenerateRecurringInvoicesJob implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        app(RecurringInvoiceService::class)->generateDueInvoices();
    }
}
