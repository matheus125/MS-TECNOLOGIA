<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'client_id', 'lead_id', 'stage', 'source', 'estimated_value', 'probability', 'expected_close_date', 'responsible_user_id', 'notes', 'loss_reason', 'status'])]
class ClientPipeline extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    protected $table = 'client_pipeline';

    protected function casts(): array
    {
        return [
            'estimated_value' => 'decimal:2',
            'probability' => 'decimal:2',
            'expected_close_date' => 'date',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }

    public function lead(): BelongsTo { return $this->belongsTo(Lead::class); }
    public function histories(): HasMany { return $this->hasMany(ClientPipelineHistory::class); }
}
