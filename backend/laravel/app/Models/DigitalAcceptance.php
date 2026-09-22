<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DigitalAcceptance extends Model
{
    protected $fillable = ['tenant_id', 'user_id', 'client_id', 'related_type', 'related_id', 'version', 'source', 'accepted_name', 'accepted_email', 'ip_address', 'user_agent', 'accepted_at'];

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
