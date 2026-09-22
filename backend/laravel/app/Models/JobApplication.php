<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    protected $fillable = ['tenant_id', 'name', 'email', 'phone', 'position', 'resume_path', 'message', 'status', 'reviewed_by', 'employee_id'];

    use \App\Models\Concerns\BelongsToTenant;
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
