<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    protected $fillable = [
        'tenant_id',
        'user_id',
        'title',
        'message',
        'type',
        'module',
        'related_type',
        'related_id',
        'read_at',
    ];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
