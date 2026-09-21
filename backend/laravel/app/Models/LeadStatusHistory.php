<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'lead_id', 'from_status', 'to_status', 'changed_by', 'reason'])]
class LeadStatusHistory extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    public function lead(): BelongsTo { return $this->belongsTo(Lead::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class, 'changed_by'); }
}
