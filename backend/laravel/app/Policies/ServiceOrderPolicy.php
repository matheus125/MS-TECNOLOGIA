<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\Employee;
use App\Models\ServiceOrder;
use App\Models\User;

class ServiceOrderPolicy
{
    public function view(User $user, ServiceOrder $serviceOrder): bool
    {
        if ($user->hasRole('admin', 'suporte', 'financeiro')) {
            return true;
        }

        if ($user->role === 'cliente') {
            return Client::where('user_id', $user->id)->whereKey($serviceOrder->client_id)->exists();
        }

        if ($user->role === 'funcionario') {
            return Employee::where('user_id', $user->id)->whereKey($serviceOrder->employee_id)->exists();
        }

        return false;
    }
}
