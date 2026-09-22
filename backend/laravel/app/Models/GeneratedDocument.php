<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneratedDocument extends Model
{
    protected $guarded = [];

    use \App\Models\Concerns\BelongsToTenant;
}
