<?php

namespace App\Http\Requests\Announcement;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'title' => [$required, 'string', 'max:255'],
            'message' => [$required, 'string'],
            'target_role' => ['nullable', Rule::in(['admin', 'cliente', 'suporte', 'financeiro', 'funcionario'])],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'status' => [$this->isMethod('post') ? 'nullable' : 'sometimes', Rule::in(['active', 'inactive', 'expired'])],
        ];
    }
}
