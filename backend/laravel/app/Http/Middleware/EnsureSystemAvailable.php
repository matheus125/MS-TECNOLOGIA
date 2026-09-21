<?php

namespace App\Http\Middleware;

use App\Models\MaintenanceSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSystemAvailable
{
    public function handle(Request $request, Closure $next): Response
    {
        $setting = MaintenanceSetting::orderByDesc('id')->first();
        if (! $setting?->enabled) return $next($request);
        if ($request->is('api/maintenance/*') || $request->user()?->hasRole('admin', 'super_admin')) return $next($request);
        $allowedIps = $setting->allowed_ips ?? [];
        if (in_array($request->ip(), $allowedIps, true)) return $next($request);
        return response()->json(['success' => false, 'message' => $setting->message ?: 'Sistema em manutenção.'], 503);
    }
}
