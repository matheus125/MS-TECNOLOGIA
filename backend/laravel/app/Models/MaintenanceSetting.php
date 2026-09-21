<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['enabled', 'message', 'allowed_ips', 'started_at', 'ended_at'])]
class MaintenanceSetting extends Model
{
    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
            'allowed_ips' => 'array',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }
}
