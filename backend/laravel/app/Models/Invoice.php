<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'client_id', 'recurring_service_id', 'billing_reference', 'financial_category_id', 'cost_center_id', 'payment_method_id', 'number', 'description', 'origin', 'competence', 'amount', 'due_date', 'paid_at', 'status', 'payment_method'])]
class Invoice extends Model
{
    use \App\Models\Concerns\BelongsToTenant;

    protected $appends = ['paid_amount', 'balance'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'due_date' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function recurringService(): BelongsTo
    {
        return $this->belongsTo(RecurringService::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(FinancialHistory::class);
    }

    public function getPaidAmountAttribute(): string
    {
        return number_format((float) $this->payments()
            ->where('status', 'confirmed')
            ->whereNull('reversed_at')
            ->sum('amount'), 2, '.', '');
    }

    public function getBalanceAttribute(): string
    {
        $balance = max(0, (float) $this->amount - (float) $this->paid_amount);

        return number_format($balance, 2, '.', '');
    }
}
