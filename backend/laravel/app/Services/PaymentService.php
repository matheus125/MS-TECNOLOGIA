<?php

namespace App\Services;

use App\Models\FinancialHistory;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function register(array $data, ?int $userId = null): Payment
    {
        return DB::transaction(function () use ($data, $userId): Payment {
            $key = $data['idempotency_key'] ?? null;
            if ($key) {
                $existing = Payment::where('idempotency_key', $key)->first();
                if ($existing) {
                    return $existing;
                }
            }

            $invoice = ! empty($data['invoice_id'])
                ? Invoice::query()->lockForUpdate()->findOrFail($data['invoice_id'])
                : null;

            if ($invoice) {
                if ($invoice->status === 'cancelled') {
                    throw ValidationException::withMessages(['invoice_id' => 'Não é possível pagar uma fatura cancelada.']);
                }

                $amountCents = $this->cents($data['amount']);
                $paidCents = $this->cents($invoice->payments()
                    ->where('status', 'confirmed')
                    ->whereNull('reversed_at')
                    ->sum('amount'));
                $invoiceCents = $this->cents($invoice->amount);
                if ($amountCents > ($invoiceCents - $paidCents)) {
                    throw ValidationException::withMessages(['amount' => 'O valor pago excede o saldo da fatura.']);
                }

                $data['client_id'] ??= $invoice->client_id;
                $data['tenant_id'] ??= $invoice->tenant_id;
            }

            $payment = Payment::create([
                ...$data,
                'status' => $data['status'] ?? 'confirmed',
                'payment_date' => $data['payment_date'] ?? today()->toDateString(),
            ]);

            if ($invoice && $payment->status === 'confirmed') {
                $this->syncInvoice($invoice, $data['payment_method'] ?? null);
            }

            if ($invoice) {
                FinancialHistory::create([
                    'invoice_id' => $invoice->id,
                    'payment_id' => $payment->id,
                    'user_id' => $userId,
                    'action' => 'create_payment',
                    'description' => 'Pagamento registrado.',
                    'new_data' => $payment->toArray(),
                    'created_at' => now(),
                ]);
            }

            return $payment;
        });
    }

    public function reverse(Payment $payment, ?int $userId, ?string $reason = null): Payment
    {
        return DB::transaction(function () use ($payment, $userId, $reason): Payment {
            $payment = Payment::query()->lockForUpdate()->findOrFail($payment->id);
            if ($payment->status === 'reversed' || $payment->reversed_at) {
                return $payment;
            }
            if ($payment->status !== 'confirmed') {
                throw ValidationException::withMessages(['payment' => 'Somente pagamentos confirmados podem ser estornados.']);
            }

            $invoice = $payment->invoice_id ? Invoice::query()->lockForUpdate()->find($payment->invoice_id) : null;
            $payment->update([
                'status' => 'reversed',
                'reversed_at' => now(),
                'reversed_by' => $userId,
                'reversal_reason' => $reason,
            ]);

            if ($invoice) {
                $this->syncInvoice($invoice);
                FinancialHistory::create([
                    'invoice_id' => $invoice->id,
                    'payment_id' => $payment->id,
                    'user_id' => $userId,
                    'action' => 'reverse_payment',
                    'description' => 'Pagamento estornado.',
                    'old_data' => ['status' => 'confirmed'],
                    'new_data' => $payment->fresh()->toArray(),
                    'created_at' => now(),
                ]);
            }

            return $payment->fresh();
        });
    }

    private function syncInvoice(Invoice $invoice, ?string $paymentMethod = null): void
    {
        $paidCents = $this->cents($invoice->payments()
            ->where('status', 'confirmed')
            ->whereNull('reversed_at')
            ->sum('amount'));
        $amountCents = $this->cents($invoice->amount);
        $status = $paidCents >= $amountCents ? 'paid' : ($paidCents > 0 ? 'partial' : ($invoice->due_date?->isPast() ? 'overdue' : 'pending'));
        $invoice->update([
            'status' => $status,
            'paid_at' => $status === 'paid' ? ($invoice->paid_at ?? now()) : null,
            'payment_method' => $paymentMethod ?? $invoice->payment_method,
        ]);
    }

    private function cents(mixed $value): int
    {
        return (int) round(((float) $value) * 100);
    }
}
