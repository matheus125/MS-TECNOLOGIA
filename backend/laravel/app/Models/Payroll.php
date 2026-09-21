<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded([])]
class Payroll extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    protected $appends = ['is_official'];

    public function getIsOfficialAttribute(): bool
    {
        return false;
    }
    protected function casts(): array
    {
        return [
            'reference_month' => 'date',
            'base_salary' => 'decimal:2',
            'benefits_total' => 'decimal:2',
            'discounts_total' => 'decimal:2',
            'overtime_total' => 'decimal:2',
            'net_salary' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }
}
