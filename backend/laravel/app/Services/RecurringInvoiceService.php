<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\RecurringService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RecurringInvoiceService
{
    public function generateDueInvoices(): int
    {
        $created = 0;

        RecurringService::where('status', 'active')
            ->where('auto_generate_invoice', true)
            ->whereDate('next_billing_date', '<=', today())
            ->pluck('id')
            ->each(function (int $serviceId) use (&$created): void {
                DB::transaction(function () use ($serviceId, &$created): void {
                    $service = RecurringService::query()->lockForUpdate()->find($serviceId);
                    if (! $service || $service->status !== 'active' || ! $service->auto_generate_invoice) {
                        return;
                    }

                    $reference = Carbon::parse($service->next_billing_date)->format('Y-m');
                    $invoice = Invoice::firstOrCreate(
                        ['recurring_service_id' => $service->id, 'billing_reference' => $reference],
                        [
                            'tenant_id' => $service->tenant_id,
                            'client_id' => $service->client_id,
                            'number' => 'REC-'.now()->format('YmdHis').'-'.$service->id,
                            'description' => $service->description,
                            'amount' => $service->monthly_value,
                            'due_date' => $service->next_billing_date,
                            'status' => 'pending',
                        ],
                    );

                    if ($invoice->wasRecentlyCreated) {
                        $created++;
                        $service->update(['last_billed_at' => now()]);
                    }

                    $service->update(['next_billing_date' => $this->nextDate($service)]);
                });
            });

        return $created;
    }

    private function nextDate(RecurringService $service): Carbon
    {
        $date = Carbon::parse($service->next_billing_date);

        return match ($service->billing_frequency) {
            'quarterly' => $date->addMonthsNoOverflow(3),
            'semiannual' => $date->addMonthsNoOverflow(6),
            'annual' => $date->addYearNoOverflow(),
            default => $date->addMonthNoOverflow(),
        };
    }
}
