<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutomationLog extends Model
{
    protected $guarded = [];

    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return ['executed_at' => 'datetime'];
    }
}
