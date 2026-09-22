<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PruneSiteAnalyticsJob implements ShouldQueue
{
    use Queueable;
    public function handle(): void
    {
        // Synchronous prerequisite: never delete a day before its aggregate exists.
        app()->call([new AggregateSiteAnalyticsJob, 'handle']);
        $cutoff = today()->subDays(max(1, config('site_analytics.raw_retention_days')) - 1);
        $count = DB::table('site_analytics_events')->where('occurred_at', '<', $cutoff)->delete();
        DB::table('site_analytics_sessions')->where('last_activity_at', '<', $cutoff)->delete();
        DB::table('site_analytics_daily_stats')->where('date', '<', today()->subDays(max(1, config('site_analytics.aggregate_retention_days'))))->delete();
        Log::info('site_analytics.pruned', ['events' => $count]);
    }
}
