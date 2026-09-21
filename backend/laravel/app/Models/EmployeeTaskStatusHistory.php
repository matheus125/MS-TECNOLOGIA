<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['tenant_id', 'task_id', 'from_status', 'to_status', 'changed_by', 'reason'])]
class EmployeeTaskStatusHistory extends Model
{
}
