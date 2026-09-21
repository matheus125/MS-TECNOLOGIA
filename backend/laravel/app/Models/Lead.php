<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'name', 'email', 'phone', 'company_name', 'document', 'source', 'interest', 'message', 'status', 'loss_reason', 'converted_client_id', 'assigned_to'])]
class Lead extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    public function convertedClient(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'converted_client_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }

    public function statusHistories(): HasMany { return $this->hasMany(LeadStatusHistory::class); }
}
