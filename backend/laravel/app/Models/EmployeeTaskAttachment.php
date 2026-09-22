<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTaskAttachment extends Model
{
    protected $guarded = [];

    use \App\Models\Concerns\BelongsToTenant;
}
