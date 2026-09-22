<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserConsent extends Model
{
    protected $fillable = ['tenant_id', 'user_id', 'type', 'version', 'purpose', 'status', 'accepted_at', 'revoked_at', 'ip_address', 'user_agent'];

    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return [
            'accepted_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
