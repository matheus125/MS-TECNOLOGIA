<?php

namespace App\Policies;

use App\Models\User;

class StockPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin', 'suporte', 'funcionario');
    }

    public function mutate(User $user): bool
    {
        return $user->hasRole('admin');
    }
}
