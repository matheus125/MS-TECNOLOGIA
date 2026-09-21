<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\SupportTicket;
use App\Models\User;

class SupportTicketPolicy
{
    public function view(User $user, SupportTicket $ticket): bool
    {
        return $user->hasRole('admin', 'suporte')
            || ($user->hasRole('funcionario') && $ticket->assigned_to === $user->id)
            || Client::where('user_id', $user->id)->whereKey($ticket->client_id)->exists();
    }
}
