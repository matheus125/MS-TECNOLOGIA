<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    protected $guarded = [];

    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return ['sent_at' => 'datetime'];
    }
}
