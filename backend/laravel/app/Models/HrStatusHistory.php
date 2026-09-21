<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['tenant_id', 'entity_type', 'entity_id', 'old_status', 'new_status', 'changed_by', 'reason'])]
class HrStatusHistory extends Model
{
    use \App\Models\Concerns\BelongsToTenant;

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }
}
