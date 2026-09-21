<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'priority', 'response_time_minutes', 'resolution_time_minutes', 'status'])]
class SupportSla extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
}
