<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Payment\PaymentRequest;
use App\Models\Client;
use App\Models\FinancialHistory;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends ApiController
{
    public function __construct(private readonly PaymentService $payments)
    {
    }

    public function index(Request $request)
    {
        $query = Payment::query()->with(['client', 'invoice'])->latest();

        if ($request->user()->role === 'cliente') {
            $query->whereIn('client_id', Client::where('user_id', $request->user()->id)->pluck('id'));
        }

        $query->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->integer('client_id')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('date_from'), fn ($query) => $query->whereDate('payment_date', '>=', $request->date('date_from')));
        $query->when($request->filled('date_to'), fn ($query) => $query->whereDate('payment_date', '<=', $request->date('date_to')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(PaymentRequest $request)
    {
        $data = $request->validated();
        $data['idempotency_key'] ??= $request->header('Idempotency-Key');
        $payment = $this->payments->register($data, $request->user()->id);

        Log::info('Pagamento registrado.', ['payment_id' => $payment->id, 'user_id' => $request->user()->id]);
        FinancialHistory::create([
            'invoice_id' => $payment->invoice_id,
            'payment_id' => $payment->id,
            'user_id' => $request->user()->id,
            'action' => 'create_payment',
            'description' => 'Pagamento registrado.',
            'new_data' => $payment->toArray(),
            'created_at' => now(),
        ]);

        return $this->created($payment);
    }

    public function reverse(Request $request, Payment $payment)
    {
        abort_unless($request->user()?->hasRole('admin', 'financeiro'), 403, 'Acesso não autorizado.');
        $data = $request->validate(['reason' => ['nullable', 'string', 'max:255']]);
        $payment = $this->payments->reverse($payment, $request->user()->id, $data['reason'] ?? null);

        return $this->ok($payment, 'Pagamento estornado com sucesso.');
    }
}
