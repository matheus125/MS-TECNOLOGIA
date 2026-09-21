<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'client_id', 'employee_id', 'ticket_id', 'service_order_id', 'service_project_id', 'title', 'description', 'type', 'modality', 'status', 'scheduled_at', 'ends_at', 'timezone', 'started_at', 'finished_at', 'location', 'cancellation_reason', 'rescheduled_from_id', 'created_by'])]
class Appointment extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'ends_at' => 'datetime',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function histories(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(AppointmentHistory::class); }
}
