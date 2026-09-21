<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'user_id', 'client_id', 'type', 'status', 'description', 'requested_at', 'completed_at', 'identity_verified_at', 'analysis_at', 'execution_at', 'validated_at', 'processed_by', 'data_map', 'evidence', 'retention_until'])]
class PrivacyRequest extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return [
            'requested_at' => 'datetime',
            'completed_at' => 'datetime',
            'identity_verified_at' => 'datetime', 'analysis_at' => 'datetime', 'execution_at' => 'datetime', 'validated_at' => 'datetime', 'retention_until' => 'datetime',
            'data_map' => 'array', 'evidence' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
