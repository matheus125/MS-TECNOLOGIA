<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = ['name', 'description', 'price', 'billing_cycle', 'max_users', 'max_clients', 'max_storage_mb', 'max_tickets_per_month', 'features', 'status', 'trial_days', 'allow_trial'];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'price' => 'decimal:2',
            'allow_trial' => 'boolean',
        ];
    }
}
