<?php

namespace App\Http\Requests\Invoice;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'cliente', 'financeiro') ?? false;
    }

    public function rules(): array
    {
        $invoiceId = $this->route('invoice')?->id;
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'client_id' => [$required, 'exists:clients,id'],
            'number' => [$this->isMethod('post') ? 'nullable' : 'sometimes', 'string', 'max:80', Rule::unique('invoices')->ignore($invoiceId)],
            'description' => [$required, 'string', 'max:255'],
            'origin' => ['nullable', 'string', 'max:40'],
            'competence' => ['nullable', 'date_format:Y-m'],
            'amount' => [$required, 'numeric', 'min:0.01'],
            'due_date' => ['nullable', 'date'],
            'paid_at' => ['nullable', 'date'],
            'status' => [$this->isMethod('post') ? 'nullable' : 'sometimes', Rule::in(['pending', 'partial', 'paid', 'overdue', 'cancelled'])],
            'payment_method' => ['nullable', 'string', 'max:80'],
        ];
    }
}
