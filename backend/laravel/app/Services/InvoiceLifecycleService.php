<?php

namespace App\Services;

use App\Models\Invoice;

class InvoiceLifecycleService
{
    public function markOverdue(): int
    {
        return Invoice::query()
            ->where('status', 'pending')
            ->whereDate('due_date', '<', now())
            ->update(['status' => 'overdue']);
    }
}
