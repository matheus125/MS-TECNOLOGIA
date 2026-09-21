<?php

namespace App\Services;

use App\Models\SecurityEvent;
use App\Models\User;
use Illuminate\Http\Request;

class SecurityEventService
{
    public function record(
        string $type,
        string $severity = 'low',
        ?string $description = null,
        ?User $user = null,
        ?Request $request = null,
    ): SecurityEvent {
        return SecurityEvent::create([
            'tenant_id' => $user?->tenant_id,
            'user_id' => $user?->id,
            'type' => $type,
            'severity' => $severity,
            'classification' => 'observed',
            'description' => $description,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'created_at' => now(),
        ]);
    }
}
