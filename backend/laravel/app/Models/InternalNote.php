<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternalNote extends Model
{
    protected $fillable = ['tenant_id', 'user_id', 'related_type', 'related_id', 'note'];

    use \App\Models\Concerns\BelongsToTenant;
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
