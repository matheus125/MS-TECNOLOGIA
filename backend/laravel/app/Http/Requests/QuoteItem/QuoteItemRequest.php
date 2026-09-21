<?php

namespace App\Http\Requests\QuoteItem;

use Illuminate\Foundation\Http\FormRequest;

class QuoteItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'comercial') ?? false;
    }

    public function rules(): array
    {
        return [
            'description' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'unit_value' => ['required', 'numeric', 'min:0'],
        ];
    }
}
