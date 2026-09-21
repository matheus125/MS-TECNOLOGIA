<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Employee;
use App\Models\User;

class AppointmentPolicy
{
    public function view(User $user, Appointment $appointment): bool
    {
        if ($user->hasRole('admin', 'suporte')) {
            return true;
        }

        if ($user->role === 'cliente') {
            return Client::where('user_id', $user->id)->whereKey($appointment->client_id)->exists();
        }

        if ($user->role === 'funcionario') {
            return Employee::where('user_id', $user->id)->whereKey($appointment->employee_id)->exists();
        }

        return false;
    }
}
