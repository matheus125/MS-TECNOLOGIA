<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportSla extends Model
{
    protected $fillable = ['name', 'priority', 'response_time_minutes', 'resolution_time_minutes', 'status'];

    use \App\Models\Concerns\BelongsToTenant;
}
