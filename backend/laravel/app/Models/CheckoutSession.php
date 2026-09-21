<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['tenant_registration_id', 'plan_id', 'amount', 'status', 'payment_method', 'expires_at', 'paid_at', 'idempotency_key', 'saas_payment_id'])]
class CheckoutSession extends Model
{
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }
}
