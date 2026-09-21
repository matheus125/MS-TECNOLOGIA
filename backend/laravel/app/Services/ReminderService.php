<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\Invoice;
use App\Models\ReminderLog;

class ReminderService
{
    public function createDueReminders(): int
    {
        $count = 0;

        Invoice::whereIn('status', ['pending', 'overdue'])
            ->whereDate('due_date', '<=', now()->addDays(3))
            ->with('client')
            ->get()
            ->each(function (Invoice $invoice) use (&$count): void {
                if (! $invoice->client?->email) {
                    return;
                }

                $type = $invoice->due_date?->isPast() ? 'invoice_overdue' : 'invoice_due';
                $key = 'invoice-'.$invoice->id.'-'.$type.'-'.today()->toDateString();
                $exists = ReminderLog::where('idempotency_key', $key)->exists();

                if (! $exists) {
                    $this->createAndDispatch($invoice, $type, $invoice->client->email, $type === 'invoice_overdue' ? 'Lembrete de cobrança vencida.' : 'Lembrete de cobrança próxima do vencimento.', $invoice->tenant_id, $key);
                    $count++;
                }
            });

        Contract::where('status', 'active')
            ->whereDate('end_date', '<=', now()->addDays(30))
            ->with('client')
            ->get()
            ->each(function (Contract $contract) use (&$count): void {
                if (! $contract->client?->email) return;
                $key = 'contract-expiring-'.$contract->id.'-'.today()->toDateString();
                if (! ReminderLog::where('idempotency_key', $key)->exists()) {
                    $this->createAndDispatch($contract, 'contract_expiring', $contract->client->email, 'Contrato próximo do vencimento.', $contract->tenant_id, $key);
                    $count++;
                }
            });

        return $count;
    }

    private function createAndDispatch($model, string $type, string $recipient, string $message, ?int $tenantId, ?string $key = null): void
    {
        $key ??= strtolower(class_basename($model)).'-'.$model->id.'-'.$type.'-'.today()->toDateString();
        $reminder = ReminderLog::create([
            'tenant_id' => $tenantId,
            'related_type' => $model::class,
            'related_id' => $model->id,
            'recipient_email' => $recipient,
            'type' => $type,
            'status' => 'pending',
            'idempotency_key' => $key,
            'scheduled_at' => now(),
            'message' => $message,
        ]);
        $email = app(EmailService::class)->sendModel($model, $recipient, $message, $message);
        $reminder->update([
            'status' => in_array($email->status, ['sent', 'delivered'], true) ? 'sent' : ($email->status === 'failed' ? 'failed' : 'prepared'),
            'sent_at' => in_array($email->status, ['sent', 'delivered'], true) ? now() : null,
        ]);
    }
}
