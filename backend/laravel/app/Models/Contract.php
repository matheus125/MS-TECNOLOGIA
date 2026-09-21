<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'client_id', 'service_project_id', 'title', 'contract_type', 'contract_number', 'start_date', 'end_date', 'value', 'periodicity', 'conditions', 'responsible_user_id', 'renewed_from_id', 'status', 'file_path', 'renewal_type', 'auto_renew', 'notice_days_before_expiration', 'cancellation_reason', 'cancelled_at', 'accepted_at'])]
class Contract extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'value' => 'decimal:2',
            'auto_renew' => 'boolean',
            'cancelled_at' => 'datetime',
            'accepted_at' => 'datetime',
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

    public function responsible(): BelongsTo { return $this->belongsTo(User::class, 'responsible_user_id'); }
    public function renewedFrom(): BelongsTo { return $this->belongsTo(self::class, 'renewed_from_id'); }
    public function renewals(): HasMany { return $this->hasMany(self::class, 'renewed_from_id'); }
    public function statusHistories(): HasMany { return $this->hasMany(ContractStatusHistory::class); }
    public function versions(): HasMany { return $this->hasMany(ContractVersion::class); }
}
