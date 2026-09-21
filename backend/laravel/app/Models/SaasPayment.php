<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['tenant_id', 'subscription_id', 'checkout_session_id', 'amount', 'due_date', 'paid_at', 'status', 'payment_method', 'transaction_code', 'idempotency_key'])]
class SaasPayment extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'due_date' => 'date',
            'paid_at' => 'datetime',
        ];
    }
}
