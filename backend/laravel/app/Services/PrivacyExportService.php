<?php

namespace App\Services;

use App\Models\Client;
use App\Models\User;
use App\Models\UserConsent;

class PrivacyExportService
{
    public function exportFor(User $requester, ?int $clientId = null): array
    {
        $client = $clientId ? Client::where('tenant_id', $requester->tenant_id)->find($clientId) : Client::where('tenant_id', $requester->tenant_id)->where('user_id', $requester->id)->first();

        return [
            'generated_at' => now()->toISOString(),
            'user' => $requester->only(['id', 'tenant_id', 'name', 'email', 'role', 'status', 'last_login_at', 'created_at']),
            'client' => $client?->only(['id', 'tenant_id', 'name', 'email', 'phone', 'company_name', 'status', 'origin', 'created_at']),
            'consents' => UserConsent::where('user_id', $requester->id)->get()->map->only(['type', 'purpose', 'version', 'status', 'accepted_at', 'revoked_at'])->values(),
        ];
    }
}
