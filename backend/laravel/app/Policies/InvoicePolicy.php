<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function view(User $user, Invoice $invoice): bool
    {
        return $user->hasRole('admin', 'financeiro')
            || Client::where('user_id', $user->id)->whereKey($invoice->client_id)->exists();
    }

    public function manage(User $user): bool
    {
        return $user->hasRole('admin', 'financeiro');
    }
}
