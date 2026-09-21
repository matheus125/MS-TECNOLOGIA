<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        app()->forgetInstance('currentTenantId');
        $user = $request->user();

        if (! $user || $user->hasRole('super_admin')) {
            return $next($request);
        }

        $tenantId = $user->tenant_id ?: Tenant::query()->where('status', 'active')->value('id');

        if ($tenantId) {
            app()->instance('currentTenantId', $tenantId);
        }

        return $next($request);
    }
}
