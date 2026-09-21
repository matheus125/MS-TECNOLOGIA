<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'client_id', 'quote_id', 'client_pipeline_id', 'title', 'description', 'terms', 'proposal_number', 'version', 'value', 'valid_until', 'status', 'file_path', 'created_by', 'approved_at', 'rejected_at'])]
class Proposal extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'valid_until' => 'date',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function quote(): BelongsTo { return $this->belongsTo(Quote::class); }
    public function pipeline(): BelongsTo { return $this->belongsTo(ClientPipeline::class, 'client_pipeline_id'); }
    public function versions(): HasMany { return $this->hasMany(ProposalVersion::class); }
}
