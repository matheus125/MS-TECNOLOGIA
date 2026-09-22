<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentHistory extends Model
{
    protected $fillable = ['tenant_id', 'appointment_id', 'action', 'old_data', 'new_data', 'reason', 'changed_by'];

    protected function casts(): array
    {
        return ['old_data' => 'array', 'new_data' => 'array'];
    }
}
