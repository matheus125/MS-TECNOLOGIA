<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'cliente', 'suporte', 'comercial', 'customer_success') ?? false;
    }

    public function rules(): array
    {
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'user_id' => ['nullable', 'exists:users,id'],
            'name' => [$required, 'string', 'max:255'],
            'document' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'company_document' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'size:2'],
            'zip_code' => ['nullable', 'string', 'max:20'],
            'status' => [$this->isMethod('post') ? 'nullable' : 'sometimes', Rule::in(['active', 'inactive', 'blocked'])],
            'origin' => [$this->isMethod('post') ? 'nullable' : 'sometimes', Rule::in(['lead', 'manual', 'site', 'importacao', 'indicacao', 'administrativo', 'customer_success', 'outro'])],
        ];
    }
}
