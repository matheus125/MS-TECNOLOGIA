<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemUpdate extends Model
{
    protected $fillable = ['version', 'title', 'description', 'status', 'released_at', 'installed_at'];

    protected function casts(): array
    {
        return [
            'released_at' => 'datetime',
            'installed_at' => 'datetime',
        ];
    }
}
