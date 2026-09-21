<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'entity_type', 'entity_id', 'old_status', 'new_status', 'changed_by', 'metadata'])]
class OperationalStatusHistory extends Model
{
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
