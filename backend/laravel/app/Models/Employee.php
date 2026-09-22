<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = ['tenant_id', 'user_id', 'employee_code', 'name', 'document', 'phone', 'email', 'position', 'department', 'manager_id', 'admission_date', 'termination_date', 'status'];

    use \App\Models\Concerns\BelongsToTenant;
    protected function casts(): array
    {
        return ['admission_date' => 'date', 'termination_date' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(EmployeeTask::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(self::class, 'manager_id');
    }
}
