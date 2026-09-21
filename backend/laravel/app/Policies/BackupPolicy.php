<?php

namespace App\Policies;

use App\Models\User;

class BackupPolicy
{
    public function manage(User $user): bool
    {
        return $user->hasRole('admin');
    }
}
