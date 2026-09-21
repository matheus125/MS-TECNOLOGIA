<?php

namespace App\Http\Requests\PublicSupportRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PublicSupportRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'suporte') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'status' => ['nullable', Rule::in(['new', 'reviewed', 'converted', 'discarded'])],
        ];
    }
}
