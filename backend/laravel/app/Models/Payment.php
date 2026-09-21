<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'invoice_id', 'client_id', 'payment_method_id', 'financial_category_id', 'cost_center_id', 'amount', 'payment_date', 'payment_method', 'transaction_code', 'idempotency_key', 'status', 'reversed_at', 'reversed_by', 'reversal_reason'])]
class Payment extends Model
{
    use \App\Models\Concerns\BelongsToTenant;

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'date',
            'reversed_at' => 'datetime',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
