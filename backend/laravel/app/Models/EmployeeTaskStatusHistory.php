<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTaskStatusHistory extends Model
{
    protected $fillable = ['tenant_id', 'task_id', 'from_status', 'to_status', 'changed_by', 'reason'];

}
