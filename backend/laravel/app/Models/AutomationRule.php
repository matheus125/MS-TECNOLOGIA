<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded([])]
class AutomationRule extends Model
{
    protected function casts(): array
    {
        return [
            'conditions' => 'array',
            'actions' => 'array',
        ];
    }
}

