<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'settings' => ['required', 'array', 'min:1'],
            'settings.*.key' => ['required', 'string', 'max:120'],
            'settings.*.value' => ['nullable'],
            'settings.*.type' => ['nullable', Rule::in(['string', 'integer', 'decimal', 'boolean', 'json', 'secret'])],
            'settings.*.group' => ['nullable', Rule::in(['company', 'email', 'security', 'financial', 'support', 'appearance', 'backup', 'hr', 'system'])],
            'settings.*.description' => ['nullable', 'string', 'max:500'],
        ];
    }
}
