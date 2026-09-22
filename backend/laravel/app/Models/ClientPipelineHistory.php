<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientPipelineHistory extends Model
{
    protected $fillable = ['tenant_id', 'client_pipeline_id', 'from_stage', 'to_stage', 'changed_by', 'reason'];

    use \App\Models\Concerns\BelongsToTenant;

    public function pipeline(): BelongsTo { return $this->belongsTo(ClientPipeline::class, 'client_pipeline_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class, 'changed_by'); }
}
