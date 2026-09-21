<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['tenant_id', 'appointment_id', 'action', 'old_data', 'new_data', 'reason', 'changed_by'])]
class AppointmentHistory extends Model
{
    protected function casts(): array
    {
        return ['old_data' => 'array', 'new_data' => 'array'];
    }
}
