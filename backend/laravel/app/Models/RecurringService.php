<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'client_id', 'service_project_id', 'description', 'monthly_value', 'billing_day', 'billing_frequency', 'billing_start_date', 'billing_end_date', 'next_billing_date', 'last_billed_at', 'auto_generate_invoice', 'status'])]
class RecurringService extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return [
            'monthly_value' => 'decimal:2',
            'billing_start_date' => 'date',
            'billing_end_date' => 'date',
            'next_billing_date' => 'date',
            'last_billed_at' => 'datetime',
            'auto_generate_invoice' => 'boolean',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function serviceProject(): BelongsTo
    {
        return $this->belongsTo(ServiceProject::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
