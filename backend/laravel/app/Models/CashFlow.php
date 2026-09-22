<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashFlow extends Model
{
    protected $guarded = [];

    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'flow_date' => 'date',
        ];
    }
}
