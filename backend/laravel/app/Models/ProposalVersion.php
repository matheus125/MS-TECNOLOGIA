<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'proposal_id', 'version', 'snapshot', 'changed_by'])]
class ProposalVersion extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array { return ['snapshot' => 'array']; }
    public function proposal(): BelongsTo { return $this->belongsTo(Proposal::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class, 'changed_by'); }
}
