<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Invoice\InvoiceRequest;
use App\Models\Client;
use App\Models\FinancialHistory;
use App\Models\Invoice;
use App\Models\RecurringService;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\RecurringInvoiceService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class InvoiceController extends ApiController
{
    public function index(Request $request)
    {
        $query = Invoice::query()->with('client')->latest();

        if ($request->user()->role === 'cliente') {
            $query->whereIn('client_id', Client::where('user_id', $request->user()->id)->pluck('id'));
        }

        $query->when($request->filled('q'), function ($query) use ($request): void {
            $term = '%'.$request->string('q')->toString().'%';
            $query->where(fn ($query) => $query->where('number', 'like', $term)->orWhere('description', 'like', $term));
        });
        $query->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->integer('client_id')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('due_from'), fn ($query) => $query->whereDate('due_date', '>=', $request->date('due_from')));
        $query->when($request->filled('due_to'), fn ($query) => $query->whereDate('due_date', '<=', $request->date('due_to')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(InvoiceRequest $request)
    {
        $data = $request->validated();
        $invoice = DB::transaction(function () use ($data): Invoice {
            $data['number'] = $data['number'] ?? $this->nextInvoiceNumber();
            $data['due_date'] = $data['due_date'] ?? now()->addDays((int) SystemSetting::valueFor('default_due_days', 10))->toDateString();
            return Invoice::create($data);
        });

        Log::info('Fatura criada.', ['invoice_id' => $invoice->id, 'user_id' => $request->user()->id]);
        $this->audit($request, 'create_invoice', 'invoices', "Fatura {$invoice->number} criada.");
        $this->financialHistory($request, $invoice, null, 'create_invoice', 'Fatura criada.', null, $invoice->toArray());
        $this->notifyClient($invoice, 'Nova fatura disponível', "A fatura {$invoice->number} foi criada.", 'financial');

        return $this->created($invoice);
    }

    public function show(Request $request, Invoice $invoice)
    {
        $this->authorizeInvoice($request, $invoice);

        return $this->ok($invoice->load(['client', 'payments']));
    }

    public function update(InvoiceRequest $request, Invoice $invoice)
    {
        $this->authorizeInvoice($request, $invoice);
        $old = $invoice->toArray();
        $data = $request->validated();
        if (($data['status'] ?? null) === 'paid' && (float) $invoice->balance > 0) {
            abort(422, 'A fatura só pode ser quitada por um pagamento confirmado.');
        }
        if (($data['status'] ?? null) === 'cancelled' && (float) $invoice->paid_amount > 0) {
            abort(422, 'Fatura com recebimentos não pode ser cancelada diretamente.');
        }
        $invoice->update($data);
        $this->financialHistory($request, $invoice, null, 'update_invoice', 'Fatura atualizada.', $old, $invoice->fresh()->toArray());

        return $this->ok($invoice, 'Fatura atualizada com sucesso.');
    }

    public function markAsPaid(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'amount' => ['nullable', 'numeric', 'gt:0'],
            'payment_method' => ['nullable', 'string', 'max:80'],
            'transaction_code' => ['nullable', 'string', 'max:120'],
            'payment_date' => ['nullable', 'date'],
        ]);

        $this->authorizeInvoice($request, $invoice);
        $data['invoice_id'] = $invoice->id;
        $data['amount'] ??= $invoice->amount;
        $data['idempotency_key'] = $request->header('Idempotency-Key');
        $payment = app(PaymentService::class)->register($data, $request->user()->id);

        Log::info('Pagamento registrado por baixa de fatura.', [
            'invoice_id' => $invoice->id,
            'payment_id' => $payment->id,
            'user_id' => $request->user()->id,
        ]);
        $this->audit($request, 'mark_invoice_paid', 'invoices', "Fatura {$invoice->number} marcada como paga.");
        $this->financialHistory($request, $invoice, $payment->id, 'mark_invoice_paid', 'Pagamento registrado.', null, ['invoice' => $invoice->fresh()->toArray(), 'payment' => $payment->toArray()]);
        app(NotificationService::class)->notifyRoles(
            ['admin', 'financeiro'],
            'Pagamento confirmado',
            "A fatura {$invoice->number} foi marcada como paga.",
            'financial',
            'invoices',
            $invoice,
            $invoice->client?->user?->tenant_id,
        );

        return $this->ok(['invoice' => $invoice->fresh(), 'payment' => $payment], 'Pagamento registrado.');
    }

    public function cancel(Request $request, Invoice $invoice)
    {
        $this->authorizeInvoice($request, $invoice);
        $old = $invoice->toArray();
        $invoice->update(['status' => 'cancelled']);
        $this->financialHistory($request, $invoice, null, 'cancel_invoice', 'Fatura cancelada.', $old, $invoice->fresh()->toArray());

        return $this->ok($invoice, 'Fatura cancelada com sucesso.');
    }

    public function generateRecurring(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'financeiro'), 403, 'Acesso não autorizado.');

        $count = app(RecurringInvoiceService::class)->generateDueInvoices();
        $this->audit($request, 'generate_recurring_invoices', 'invoices', $count.' fatura(s) recorrente(s) gerada(s).');

        return $this->ok(['generated' => $count], 'Faturas recorrentes processadas.');
    }

    private function nextInvoiceNumber(): string
    {
        $prefix = (string) SystemSetting::valueFor('invoice_prefix', 'FAT');
        $next = (int) SystemSetting::valueFor('next_invoice_number', 1);

        do {
            $number = $prefix.'-'.now()->format('Y').'-'.str_pad((string) $next, 6, '0', STR_PAD_LEFT);
            $next++;
        } while (Invoice::where('number', $number)->exists());

        SystemSetting::upsertValue('next_invoice_number', $next, 'integer', 'financial', 'Próximo número de fatura.');

        return $number;
    }

    private function authorizeInvoice(Request $request, Invoice $invoice): void
    {
        if ($request->user()->role !== 'cliente') {
            return;
        }

        $clientIds = Client::where('user_id', $request->user()->id)->pluck('id');
        abort_if(! $clientIds->contains($invoice->client_id), 403, 'Acesso não autorizado.');
    }

    private function notifyClient(Invoice $invoice, string $title, string $message, string $type): void
    {
        $userId = $invoice->client?->user_id;

        if ($userId) {
            $user = User::find($userId);

            if ($user) {
                app(NotificationService::class)->notifyUser($user, $title, $message, $type, 'invoices', $invoice);
            }
        }
    }

    private function financialHistory(Request $request, Invoice $invoice, ?int $paymentId, string $action, string $description, ?array $oldData = null, ?array $newData = null): void
    {
        FinancialHistory::create([
            'invoice_id' => $invoice->id,
            'payment_id' => $paymentId,
            'user_id' => $request->user()?->id,
            'action' => $action,
            'description' => $description,
            'old_data' => $oldData,
            'new_data' => $newData,
            'created_at' => now(),
        ]);
    }
}
