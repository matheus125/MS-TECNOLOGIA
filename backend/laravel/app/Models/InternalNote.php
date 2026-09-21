<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'user_id', 'related_type', 'related_id', 'note'])]
class InternalNote extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
