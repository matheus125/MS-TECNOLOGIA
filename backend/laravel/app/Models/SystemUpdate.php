<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['version', 'title', 'description', 'status', 'released_at', 'installed_at'])]
class SystemUpdate extends Model
{
    protected function casts(): array
    {
        return [
            'released_at' => 'datetime',
            'installed_at' => 'datetime',
        ];
    }
}
