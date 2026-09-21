<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function view(User $user, Document $document): bool
    {
        return $user->hasRole('admin')
            || ($document->visibility !== 'client' && $user->hasRole('suporte', 'financeiro', 'funcionario'))
            || ($document->visibility === 'client' && Client::where('user_id', $user->id)->whereKey($document->client_id)->exists());
    }
}
