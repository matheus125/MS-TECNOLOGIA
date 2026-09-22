<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSession extends Model
{
    protected $fillable = ['tenant_id', 'user_id', 'token_id', 'ip_address', 'user_agent', 'device_name', 'last_activity_at', 'revoked_at'];

    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return [
            'last_activity_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
