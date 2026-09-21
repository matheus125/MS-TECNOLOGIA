<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'suporte', 'financeiro', 'funcionario') ?? false;
    }

    public function rules(): array
    {
        return [
            'client_id' => ['nullable', 'exists:clients,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'max:20480'],
            'file_path' => ['nullable', 'string', 'max:255'],
            'file_type' => ['nullable', 'string', 'max:120'],
            'visibility' => ['nullable', Rule::in(['client', 'internal', 'employee', 'restricted', 'public'])],
            'category' => ['nullable', Rule::in(['contract', 'invoice', 'support', 'client', 'internal', 'other'])],
            'expires_at' => ['nullable', 'date'],
            'related_type' => ['nullable', Rule::in(['client', 'contract', 'invoice', 'support_ticket'])],
            'related_id' => ['nullable', 'integer'],
        ];
    }
}
