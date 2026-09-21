<?php

namespace App\Http\Requests\RecurringService;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RecurringServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'financeiro') ?? false;
    }

    public function rules(): array
    {
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'client_id' => [$required, 'exists:clients,id'],
            'service_project_id' => ['nullable', 'exists:services_projects,id'],
            'description' => [$required, 'string', 'max:255'],
            'monthly_value' => [$required, 'numeric', 'min:0.01'],
            'billing_day' => [$required, 'integer', 'between:1,28'],
            'billing_frequency' => ['nullable', Rule::in(['monthly', 'quarterly', 'semiannual', 'annual'])],
            'billing_start_date' => ['nullable', 'date'],
            'billing_end_date' => ['nullable', 'date', 'after_or_equal:billing_start_date'],
            'next_billing_date' => [$required, 'date'],
            'auto_generate_invoice' => ['nullable', 'boolean'],
            'status' => [$this->isMethod('post') ? 'nullable' : 'sometimes', Rule::in(['active', 'paused', 'cancelled'])],
        ];
    }
}
