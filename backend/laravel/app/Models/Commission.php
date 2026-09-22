<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'base_value' => 'decimal:2',
            'percentage' => 'decimal:2',
            'commission_value' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }
}

