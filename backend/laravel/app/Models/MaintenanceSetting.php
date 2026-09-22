<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceSetting extends Model
{
    protected $fillable = ['enabled', 'message', 'allowed_ips', 'started_at', 'ended_at'];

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
