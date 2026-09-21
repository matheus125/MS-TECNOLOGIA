<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'financeiro') ?? false;
    }

    public function rules(): array
    {
        return [
            'invoice_id' => ['nullable', 'exists:invoices,id'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_date' => ['nullable', 'date'],
            'payment_method' => ['nullable', 'string', 'max:80'],
            'transaction_code' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', Rule::in(['confirmed', 'pending'])],
            'idempotency_key' => ['nullable', 'string', 'max:120'],
        ];
    }
}
