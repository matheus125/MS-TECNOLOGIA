<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OperationalStatusHistory extends Model
{
    protected $fillable = ['tenant_id', 'entity_type', 'entity_id', 'old_status', 'new_status', 'changed_by', 'metadata'];

    use \App\Models\Concerns\BelongsToTenant;

    protected function casts(): array
    {
        return ['metadata' => 'array'];
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
