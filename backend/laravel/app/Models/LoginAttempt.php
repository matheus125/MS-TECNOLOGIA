<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['email', 'ip_address', 'attempts', 'blocked_until', 'last_attempt_at'])]
class LoginAttempt extends Model
{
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
