<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContractVersion extends Model
{
    protected $fillable = ['tenant_id', 'contract_id', 'version', 'snapshot', 'changed_by'];

    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array { return ['snapshot' => 'array']; }
    public function contract(): BelongsTo { return $this->belongsTo(Contract::class); }
}
