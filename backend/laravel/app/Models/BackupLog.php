<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'type', 'status', 'file_path', 'file_size', 'checksum', 'validated_at', 'retention_until', 'message', 'started_at', 'finished_at', 'created_by'])]
class BackupLog extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'validated_at' => 'datetime', 'retention_until' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
