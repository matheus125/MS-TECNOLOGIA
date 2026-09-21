<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserSession;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class SessionControlService
{
    public function record(User $user, string $plainTextToken, Request $request): UserSession
    {
        $tokenId = str_contains($plainTextToken, '|')
            ? (int) str($plainTextToken)->before('|')->toString()
            : null;

        return UserSession::create([
            'user_id' => $user->id,
            'token_id' => $tokenId,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'device_name' => $this->deviceName($request->userAgent()),
            'last_activity_at' => now(),
        ]);
    }

    public function revoke(UserSession $session): void
    {
        $session->update(['revoked_at' => now()]);

        if ($session->token_id) {
            PersonalAccessToken::whereKey($session->token_id)->delete();
        }
    }

    private function deviceName(?string $userAgent): string
    {
        if (! $userAgent) {
            return 'Dispositivo desconhecido';
        }

        return str($userAgent)->limit(120)->toString();
    }
}
