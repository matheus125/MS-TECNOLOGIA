<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContractStatusHistory extends Model
{
    protected $fillable = ['tenant_id', 'contract_id', 'from_status', 'to_status', 'changed_by', 'reason'];

    use \App\Models\Concerns\BelongsToTenant;
    public function contract(): BelongsTo { return $this->belongsTo(Contract::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class, 'changed_by'); }
}
