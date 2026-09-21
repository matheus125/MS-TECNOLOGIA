<?php

namespace App\Http\Middleware;

use App\Services\PlanLimitService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePlanAllowsFeature
{
    public function __construct(private readonly PlanLimitService $plans) {}

    public function handle(Request $request, Closure $next, string $feature): Response
    {
        $user = $request->user();

        if ($user?->hasRole('super_admin') || ! $user?->tenant_id || $this->plans->allowsFeature($user->tenant_id, $feature)) {
            return $next($request);
        }

        abort(403, 'Recurso não disponível no plano atual.');
    }
}
