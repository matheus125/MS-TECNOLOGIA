<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isActive() || (! $user->hasRole('super_admin') && ! $user->hasRole(...$roles))) {
            return response()->json([
                'success' => false,
                'message' => 'Acesso não autorizado.',
            ], 403);
        }

        return $next($request);
    }
}
