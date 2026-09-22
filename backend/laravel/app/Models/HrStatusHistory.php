<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HrStatusHistory extends Model
{
    protected $fillable = ['tenant_id', 'entity_type', 'entity_id', 'old_status', 'new_status', 'changed_by', 'reason'];

    use \App\Models\Concerns\BelongsToTenant;

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }
}
