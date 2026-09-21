<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->hasRole('super_admin')) {
            return $next($request);
        }

        if (! in_array(config('tenancy.mode'), config('tenancy.modes'), true)) {
            abort(500, 'TENANCY_MODE inválido.');
        }

        if (config('tenancy.mode') === 'saas' && ! $user->tenant_id) {
            abort(403, 'Usuário sem empresa vinculada.');
        }

        $tenant = Tenant::find($user->tenant_id);

        if (! $tenant || $tenant->status !== 'active') {
            abort(403, 'Empresa inativa ou suspensa.');
        }

        return $next($request);
    }
}
