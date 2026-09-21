<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'employee_id', 'service_project_id', 'title', 'description', 'status', 'priority', 'due_date', 'started_at', 'completed_at', 'blocked_reason', 'reopened_count', 'created_by'])]
class EmployeeTask extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return ['due_date' => 'date', 'started_at' => 'datetime', 'completed_at' => 'datetime'];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function serviceProject(): BelongsTo
    {
        return $this->belongsTo(ServiceProject::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function statusHistories(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(EmployeeTaskStatusHistory::class, 'task_id'); }
}
