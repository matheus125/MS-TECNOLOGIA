<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'user_id', 'client_id', 'related_type', 'related_id', 'version', 'source', 'accepted_name', 'accepted_email', 'ip_address', 'user_agent', 'accepted_at'])]
class DigitalAcceptance extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return ['accepted_at' => 'datetime'];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
