<?php

namespace App\Http\Requests\StockMovement;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StockMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'stock_item_id' => ['required', 'exists:stock_items,id'],
            'type' => ['required', Rule::in(['in', 'out', 'adjustment', 'ENTRY', 'EXIT', 'POSITIVE_ADJUSTMENT', 'NEGATIVE_ADJUSTMENT', 'RETURN'])],
            'quantity' => ['required', 'numeric', 'min:0'],
            'reason' => ['nullable', 'string'],
            'related_type' => ['nullable', 'string', 'max:120'],
            'related_id' => ['nullable', 'integer'],
        ];
    }
}
