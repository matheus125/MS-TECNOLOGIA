<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\User\UserRequest;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\SecurityEventService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use App\Services\PlanLimitService;

class UserController extends ApiController
{
    public function index(Request $request)
    {
        $query = User::query()->latest();

        $query->when($request->filled('q'), function ($query) use ($request): void {
            $term = '%'.$request->string('q')->toString().'%';
            $query->where(fn ($query) => $query
                ->where('name', 'like', $term)
                ->orWhere('email', 'like', $term));
        });
        $query->when($request->filled('role'), fn ($query) => $query->where('role', $request->string('role')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(UserRequest $request, PlanLimitService $limits)
    {
        if ($request->user()->tenant_id) $limits->assertWithinLimit($request->user()->tenant_id, 'users');
        $user = User::create($request->validated());

        Log::info('Usuário criado.', ['user_id' => $user->id, 'created_by' => $request->user()->id]);

        return $this->created($user);
    }

    public function show(User $user)
    {
        return $this->ok($user);
    }

    public function update(UserRequest $request, User $user, SecurityEventService $events)
    {
        $oldRole = $user->role;
        $user->update($request->validated());

        if ($oldRole !== $user->role) {
            $events->record('role_changed', 'high', "Perfil alterado de {$oldRole} para {$user->role}.", $user, $request);
        }

        return $this->ok($user, 'Usuário atualizado com sucesso.');
    }

    public function destroy(Request $request, User $user)
    {
        abort_if($request->user()->is($user), 403, 'Não é permitido excluir o próprio usuário.');

        $user->delete();

        return $this->ok(null, 'Usuário removido com sucesso.');
    }

    public function resetPassword(Request $request, User $user, SecurityEventService $events)
    {
        $data = $request->validate([
            'password' => ['required', 'string', Password::min(8)],
        ]);

        $user->update(['password' => $data['password']]);

        Log::info('Senha de usuário redefinida.', [
            'target_user_id' => $user->id,
            'changed_by' => $request->user()->id,
        ]);
        $events->record('password_changed', 'high', 'Senha redefinida por administrador.', $user, $request);

        return $this->ok($user, 'Senha redefinida com sucesso.');
    }

    public function changeStatus(Request $request, User $user)
    {
        abort_if($request->user()->is($user), 403, 'Não é permitido alterar o próprio status.');

        $data = $request->validate([
            'status' => ['required', 'in:active,inactive,blocked'],
        ]);

        $user->update($data);

        return $this->ok($user, 'Status do usuário atualizado.');
    }

    public function block(Request $request, User $user, SecurityEventService $events)
    {
        abort_if($request->user()->is($user), 403, 'Não é permitido bloquear o próprio usuário.');

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $user->update([
            'status' => 'blocked',
            'blocked_at' => now(),
            'blocked_reason' => $data['reason'] ?? 'Bloqueio administrativo.',
            'blocked_by' => $request->user()->id,
        ]);
        $user->tokens()->delete();

        $events->record('suspicious_activity', 'high', 'Usuário bloqueado administrativamente.', $user, $request);
        app(NotificationService::class)->notifyRoles(
            ['admin', 'super_admin', 'compliance'],
            'Usuário bloqueado',
            "O usuário {$user->email} foi bloqueado.",
            'security',
            'users',
            $user,
            $user->tenant_id,
        );

        return $this->ok($user, 'Usuário bloqueado com sucesso.');
    }

    public function unblock(Request $request, User $user, SecurityEventService $events)
    {
        $user->update([
            'status' => 'active',
            'blocked_at' => null,
            'blocked_reason' => null,
            'blocked_by' => null,
        ]);

        $events->record('settings_changed', 'medium', 'Usuário desbloqueado administrativamente.', $user, $request);

        return $this->ok($user, 'Usuário desbloqueado com sucesso.');
    }
}
