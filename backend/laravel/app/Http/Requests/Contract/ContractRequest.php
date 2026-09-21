<?php

namespace App\Http\Requests\Contract;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContractRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'financeiro', 'customer_success') ?? false;
    }

    public function rules(): array
    {
        $contractId = $this->route('contract')?->id;
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'client_id' => [$required, 'exists:clients,id'],
            'service_project_id' => ['nullable', 'exists:services_projects,id'],
            'title' => [$required, 'string', 'max:255'],
            'contract_number' => ['nullable', 'string', 'max:120', Rule::unique('contracts')->ignore($contractId)],
            'contract_type' => ['nullable', 'string', 'max:80'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'value' => ['nullable', 'numeric', 'min:0'],
            'periodicity' => ['nullable', 'string', 'max:40'],
            'conditions' => ['nullable', 'string'],
            'responsible_user_id' => ['nullable', 'exists:users,id'],
            'status' => [$this->isMethod('post') ? 'nullable' : 'sometimes', Rule::in(['draft', 'awaiting_acceptance', 'active', 'suspended', 'closed', 'expired', 'cancelled'])],
            'renewal_type' => ['nullable', Rule::in(['manual', 'automatic', 'none'])],
            'auto_renew' => ['nullable', 'boolean'],
            'notice_days_before_expiration' => ['nullable', 'integer', 'min:0', 'max:365'],
            'cancellation_reason' => ['nullable', 'string'],
            'cancelled_at' => ['nullable', 'date'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'file_path' => ['nullable', 'string', 'max:255'],
        ];
    }
}
