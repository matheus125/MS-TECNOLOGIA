<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'user_id', 'action', 'module', 'description', 'old_values', 'new_values', 'related_type', 'related_id', 'severity', 'ip_address', 'user_agent', 'request_id', 'created_at'])]
class AuditLog extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
