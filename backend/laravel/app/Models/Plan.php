<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'description', 'price', 'billing_cycle', 'max_users', 'max_clients', 'max_storage_mb', 'max_tickets_per_month', 'features', 'status', 'trial_days', 'allow_trial'])]
class Plan extends Model
{
    protected function casts(): array
    {
        return [
            'features' => 'array',
            'price' => 'decimal:2',
            'allow_trial' => 'boolean',
        ];
    }
}
