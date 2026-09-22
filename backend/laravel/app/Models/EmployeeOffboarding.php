<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeOffboarding extends Model
{
    protected $guarded = [];

    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return [
            'checklist' => 'array',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }
}
