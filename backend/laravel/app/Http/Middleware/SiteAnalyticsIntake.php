<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SiteAnalyticsIntake
{
    public function handle(Request $request, Closure $next)
    {
        if (strlen($request->getContent()) > 4096) {
            Cache::add('site_analytics:rejected_size', 0, 86400);
            Cache::increment('site_analytics:rejected_size');
            abort(413, 'Evento muito grande.');
        }
        if (! config('site_analytics.enabled')) return response()->noContent();
        if (config('site_analytics.exclude_bots') && preg_match('/bot|crawler|spider|headless|curl|wget|python|selenium/i', $request->userAgent() ?? '')) return response()->noContent();
        return $next($request);
    }
}
