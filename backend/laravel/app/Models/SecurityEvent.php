<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'user_id', 'type', 'severity', 'classification', 'ip_address', 'user_agent', 'description', 'created_at', 'confirmed_at', 'confirmed_by'])]
class SecurityEvent extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    public $timestamps = false;

    protected function casts(): array
    {
        return ['created_at' => 'datetime', 'confirmed_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
