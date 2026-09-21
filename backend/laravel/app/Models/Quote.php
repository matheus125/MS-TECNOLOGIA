<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['client_id', 'lead_id', 'quote_number', 'title', 'description', 'notes', 'subtotal', 'discount', 'tax', 'total', 'valid_until', 'status', 'created_by', 'approved_at', 'rejected_at'])]
class Quote extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'tax' => 'decimal:2',
            'total' => 'decimal:2',
            'valid_until' => 'date',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function recalculate(): void
    {
        $subtotal = (float) $this->items()->sum('total_value');
        $discount = (float) $this->discount;
        $this->forceFill([
            'subtotal' => $subtotal,
            'total' => max($subtotal - $discount + (float) $this->tax, 0),
        ])->save();
    }
}
