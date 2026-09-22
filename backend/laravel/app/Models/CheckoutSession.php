<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckoutSession extends Model
{
    protected $fillable = ['tenant_registration_id', 'plan_id', 'amount', 'status', 'payment_method', 'expires_at', 'paid_at', 'idempotency_key', 'saas_payment_id'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }
}
