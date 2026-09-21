<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

class ClientPolicy
{
    public function view(User $user, Client $client): bool
    {
        return $user->hasRole('admin', 'suporte') || $client->user_id === $user->id;
    }
}
