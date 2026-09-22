<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginAttempt extends Model
{
    protected $fillable = ['email', 'ip_address', 'attempts', 'blocked_until', 'last_attempt_at'];

    protected function casts(): array
    {
        return [
            'blocked_until' => 'datetime',
            'last_attempt_at' => 'datetime',
        ];
    }

    public function isBlocked(): bool
    {
        return $this->blocked_until !== null && $this->blocked_until->isFuture();
    }
}
