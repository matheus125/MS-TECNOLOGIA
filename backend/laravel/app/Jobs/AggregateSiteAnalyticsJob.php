<?php

namespace App\Jobs;

use App\Services\SiteAnalytics\Reports;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AggregateSiteAnalyticsJob implements ShouldQueue
{
    use Queueable;
    public int $tries = 3;
    public int $timeout = 120;

    public function handle(Reports $reports): void
    {
        // Fill missed days as well as yesterday/today, before any retention deletion.
        $first = DB::table('site_analytics_events')->min('occurred_at');
        if (! $first) return;
        for ($day = \Illuminate\Support\Carbon::parse($first)->startOfDay(); $day->lte(today()); $day->addDay()) {
            $date = $day->toDateString();
            if ($day->lt(today()->subDay()) && DB::table('site_analytics_daily_stats')->where('date', $date)->exists()) continue;
            $t = $reports->totals($reports->query(['from' => $date, 'to' => $date]));
            DB::table('site_analytics_daily_stats')->upsert([['date' => $date,
                'visitors' => $t['visitors'], 'sessions' => $t['sessions'], 'views' => $t['views'], 'conversions' => $t['conversions'], 'aggregated_at' => now(),
            ]], ['date']);
        }
        Log::info('site_analytics.aggregated');
    }
    public function failed(?\Throwable $exception): void
    {
        Log::error('site_analytics.aggregation_failed', ['exception_type' => $exception ? get_class($exception) : null]);
    }
}
