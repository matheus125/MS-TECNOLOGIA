<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\Contract;
use App\Models\User;

class ContractPolicy
{
    public function view(User $user, Contract $contract): bool
    {
        return $user->hasRole('admin', 'financeiro')
            || Client::where('user_id', $user->id)->whereKey($contract->client_id)->exists();
    }
}
