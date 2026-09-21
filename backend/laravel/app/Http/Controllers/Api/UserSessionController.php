<?php

namespace App\Http\Controllers\Api;

use App\Models\UserSession;
use App\Services\SecurityEventService;
use App\Services\SessionControlService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserSessionController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = UserSession::with('user:id,name,email,role')
            ->latest('last_activity_at');

        if (! $request->user()->hasRole('admin', 'super_admin')) {
            $query->where('user_id', $request->user()->id);
        }

        return $this->ok($query->paginate($request->integer('per_page', 15)));
    }

    public function revoke(Request $request, UserSession $userSession, SessionControlService $sessions, SecurityEventService $events): JsonResponse
    {
        if (! $request->user()->hasRole('admin', 'super_admin') && $userSession->user_id !== $request->user()->id) {
            abort(403, 'Acesso não autorizado.');
        }

        $sessions->revoke($userSession);
        $events->record('session_revoked', 'medium', 'Sessão revogada.', $userSession->user, $request);

        return $this->ok($userSession->fresh(), 'Sessão encerrada com sucesso.');
    }
}
