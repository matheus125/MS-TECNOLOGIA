<?php

namespace App\Http\Middleware;

use App\Services\PermissionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function __construct(private readonly PermissionService $permissions) {}

    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (! str_contains($permission, '.')) {
            $action = match (true) {
                $request->isMethod('GET') => 'view',
                $request->isMethod('POST') => 'create',
                $request->isMethod('PUT'), $request->isMethod('PATCH') => 'update',
                $request->isMethod('DELETE') => 'delete',
                default => 'view',
            };
            $permission .= '.'.$action;
        }

        if (! $user || ! $this->permissions->has($user, $permission)) {
            abort(403, 'Acesso não autorizado.');
        }

        return $next($request);
    }
}
