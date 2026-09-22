<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\LoginAttempt;
use App\Models\PasswordResetToken;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\UserSession;
use App\Services\SecurityEventService;
use App\Services\SessionControlService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AuthController extends ApiController
{
    public function login(LoginRequest $request, SecurityEventService $events, SessionControlService $sessions): JsonResponse
    {
        $email = mb_strtolower($request->validated('email'));
        $ipAddress = $request->ip();
        $attempt = $this->attemptRecord($email, $ipAddress);
        $maxAttempts = $this->maxLoginAttempts();

        if ($attempt->isBlocked()) {
            Log::warning('Login bloqueado por excesso de tentativas.', [
                'email' => $email,
                'ip_address' => $ipAddress,
                'blocked_until' => $attempt->blocked_until?->toISOString(),
            ]);
            $events->record('login_blocked', 'high', "Login bloqueado para {$email}.", null, $request);

            return response()->json([
                'success' => false,
                'message' => 'Usuário bloqueado temporariamente por excesso de tentativas.',
            ], 423);
        }

        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($request->validated('password'), $user->password)) {
            $this->registerInvalidAttempt($attempt, $email, $ipAddress);
            $events->record('login_failed', $attempt->attempts >= $maxAttempts ? 'high' : 'medium', "Tentativa inválida para {$email}.", $user, $request);

            return response()->json([
                'success' => false,
                'message' => $attempt->attempts >= $maxAttempts
                    ? 'Usuário bloqueado temporariamente por excesso de tentativas.'
                    : 'Credenciais inválidas.',
            ], $attempt->attempts >= $maxAttempts ? 423 : 401);
        }

        if (! $user->isActive()) {
            $events->record('suspicious_activity', 'medium', 'Tentativa de login de usuário inativo/bloqueado.', $user, $request);

            return response()->json([
                'success' => false,
                'message' => 'Usuário inativo ou bloqueado.',
            ], 403);
        }

        $attempt->update([
            'attempts' => 0,
            'blocked_until' => null,
            'last_attempt_at' => now(),
        ]);

        $token = $user->createToken('quasar-client')->plainTextToken;
        $sessions->record($user, $token, $request);
        $user->update(['last_login_at' => now()]);

        Log::info('Login realizado com sucesso.', [
            'user_id' => $user->id,
            'email' => $email,
            'ip_address' => $ipAddress,
        ]);
        $this->audit($request, 'login', 'auth', 'Login realizado com sucesso.');

        return response()->json([
            'success' => true,
            'message' => 'Login realizado com sucesso.',
            'user' => $this->userPayload($user),
            'token' => $token,
        ]);
    }

    public function logout(Request $request, SecurityEventService $events): JsonResponse
    {
        Log::info('Logout realizado.', [
            'user_id' => $request->user()?->id,
            'email' => $request->user()?->email,
            'ip_address' => $request->ip(),
        ]);
        $this->audit($request, 'logout', 'auth', 'Logout realizado.');
        $events->record('logout', 'low', 'Logout realizado.', $request->user(), $request);

        $token = $request->user()?->currentAccessToken();
        if ($token) {
            UserSession::where('token_id', $token->id)->update(['revoked_at' => now()]);
            $token->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Logout realizado com sucesso.',
            'data' => null,
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Usuário autenticado carregado.',
            'data' => $this->userPayload($request->user()),
            'user' => $this->userPayload($request->user()),
        ]);
    }

    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $email = mb_strtolower($request->validated('email'));
        $user = User::where('email', $email)->first();

        if ($user) {
            $plainToken = Str::random(64);
            PasswordResetToken::updateOrCreate(['email' => $email], [
                'token' => hash('sha256', $plainToken),
                'created_at' => now(),
                'expires_at' => now()->addMinutes(60),
            ]);

            Log::info('Token de recuperação de senha gerado.', [
                'email' => $email,
                'reset_token_preview' => app()->isLocal() ? $plainToken : null,
            ]);
            $this->audit($request, 'forgot_password', 'auth', "Recuperação solicitada para {$email}.");
            app(SecurityEventService::class)->record('password_reset_requested', 'medium', "Recuperação solicitada para {$email}.", $user, $request);
        }

        return response()->json([
            'success' => true,
            'message' => 'Se o email existir, enviaremos as instruções de recuperação.',
            'data' => app()->isLocal() && $user ? ['token' => $plainToken] : null,
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $email = mb_strtolower($request->validated('email'));
        $record = PasswordResetToken::where('email', $email)->first();

        if (! $record || $record->expires_at?->isPast() || ! hash_equals($record->token, hash('sha256', $request->validated('token')))) {
            return response()->json([
                'success' => false,
                'message' => 'Token de recuperação inválido ou expirado.',
            ], 422);
        }

        $user = User::where('email', $email)->firstOrFail();
        $user->update(['password' => $request->validated('password')]);
        $user->tokens()->delete();
        $record->delete();

        $this->audit($request, 'reset_password', 'security', "Senha redefinida para {$email}.");
        app(SecurityEventService::class)->record('password_changed', 'high', "Senha redefinida para {$email}.", $user, $request);

        return response()->json([
            'success' => true,
            'message' => 'Senha redefinida com sucesso.',
            'data' => null,
        ]);
    }

    private function attemptRecord(string $email, ?string $ipAddress): LoginAttempt
    {
        return LoginAttempt::firstOrCreate([
            'email' => $email,
            'ip_address' => $ipAddress,
        ], [
            'attempts' => 0,
            'last_attempt_at' => now(),
        ]);
    }

    private function registerInvalidAttempt(LoginAttempt $attempt, string $email, ?string $ipAddress): void
    {
        $attempts = $attempt->attempts + 1;
        $blockedUntil = $attempts >= $this->maxLoginAttempts() ? now()->addMinutes($this->loginBlockMinutes()) : null;

        $attempt->update([
            'attempts' => $attempts,
            'blocked_until' => $blockedUntil,
            'last_attempt_at' => now(),
        ]);

        Log::warning('Tentativa inválida de login.', [
            'email' => $email,
            'ip_address' => $ipAddress,
            'attempts' => $attempts,
            'blocked_until' => $blockedUntil?->toISOString(),
        ]);
    }

    private function maxLoginAttempts(): int
    {
        return max(1, (int) SystemSetting::valueFor('max_login_attempts', 5));
    }

    private function loginBlockMinutes(): int
    {
        return max(1, (int) SystemSetting::valueFor('login_block_minutes', 15));
    }

    /**
     * @return array{id: int, name: string, email: string, role: string, status: string}
     */
    private function userPayload(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'status' => $user->status,
            'permissions' => app(\App\Services\PermissionService::class)->namesFor($user),
        ];
    }
}
