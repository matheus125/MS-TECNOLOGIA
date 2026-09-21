<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\ClientEquipment;
use App\Models\User;

class ClientEquipmentPolicy
{
    public function view(User $user, ClientEquipment $equipment): bool
    {
        if ($user->hasRole('admin', 'suporte')) {
            return true;
        }

        return $user->role === 'cliente'
            && Client::where('user_id', $user->id)->whereKey($equipment->client_id)->exists();
    }
}
