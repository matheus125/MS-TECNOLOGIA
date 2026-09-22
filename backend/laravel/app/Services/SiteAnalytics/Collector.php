<?php

namespace App\Services\SiteAnalytics;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class Collector
{
    public const EVENTS = ['page_view', 'service_view', 'search', 'cta_click', 'contact_start', 'quote_start', 'support_start'];
    public const CONVERSIONS = ['contact_submit', 'quote_submit', 'support_submit'];

    public function collect(array $data, ?string $conversionKey = null): void
    {
        DB::transaction(function () use ($data, $conversionKey) {
            if (DB::table('site_analytics_events')->where('event_uuid', $data['event_uuid'])->exists()) return;
            $hash = hash_hmac('sha256', $data['visitor_id'], config('app.key'));
            // The session row is the concurrency lock for events from the same browser session.
            $session = DB::table('site_analytics_sessions')->where('client_session_id', $data['session_id'])
                ->lockForUpdate()->first();
            if ($session && ($session->visitor_hash !== $hash || \Illuminate\Support\Carbon::parse($session->last_activity_at)->lt(now()->subMinutes(config('site_analytics.session_timeout'))))) {
                throw \Illuminate\Validation\ValidationException::withMessages(['session_id' => 'Sessão expirada ou inválida.']);
            }
            $path = Privacy::path($data['path']);
            if (! $session) {
                $campaign = [];
                foreach (['source', 'medium', 'campaign', 'content', 'term'] as $key) $campaign['utm_'.$key] = Privacy::text($data['utm_'.$key] ?? null, 100);
                $created = DB::table('site_analytics_sessions')->insertOrIgnore([
                    'client_session_id' => $data['session_id'], 'visitor_hash' => $hash,
                    'started_at' => now(), 'last_activity_at' => now(), 'landing_page' => $path, 'exit_page' => $path,
                    'source' => count(array_filter($campaign)) > 0 ? 'campaign' : Privacy::source($data['referrer'] ?? null),
                    'device_type' => $data['device_type'] ?? 'other', ...$campaign,
                ]);
                $stored = DB::table('site_analytics_sessions')->where('client_session_id', $data['session_id'])->lockForUpdate()->first();
                if ($stored->visitor_hash !== $hash) throw \Illuminate\Validation\ValidationException::withMessages(['session_id' => 'Sessão inválida.']);
                $id = $stored->id;
            } else $id = $session->id;
            $inserted = DB::table('site_analytics_events')->insertOrIgnore([
                'event_uuid' => $data['event_uuid'], 'session_id' => $id, 'event_type' => $data['event_type'],
                'path' => $path, 'occurred_at' => now(), // Server time is authoritative; no historical injection.
                'service_slug' => $data['service_slug'] ?? null, 'cta_id' => $data['cta_id'] ?? null,
                'search_term' => Privacy::text($data['search_term'] ?? null), 'results_count' => $data['results_count'] ?? null,
                'conversion_key' => $conversionKey,
            ]);
            if ($inserted) DB::table('site_analytics_sessions')->where('id', $id)->update(['last_activity_at' => now(), 'exit_page' => $path]);
            elseif (! $session && $created) DB::table('site_analytics_sessions')->where('id', $id)->delete();
        }, 3);
    }

    public function conversion(Request $request, string $type, int $recordId): void
    {
        if (! config('site_analytics.enabled')) return;
        // Optional attribution must never invalidate a business form or its successful response.
        try {
            $raw = $request->input('analytics');
            if (is_string($raw) && strlen($raw) > 1024) return;
            if (is_string($raw)) $raw = json_decode($raw, true);
            if (! is_array($raw) || ($raw['consent'] ?? false) !== true) return;
            $valid = Validator::make($raw, [
                'visitor_id' => 'required|uuid', 'session_id' => 'required|uuid', 'path' => 'required|string|max:512',
            ]);
            if ($valid->fails()) return;
            $session = DB::table('site_analytics_sessions')->where('client_session_id', $raw['session_id'])
                ->where('visitor_hash', hash_hmac('sha256', $raw['visitor_id'], config('app.key')))
                ->where('last_activity_at', '>=', now()->subMinutes(config('site_analytics.session_timeout')))->orderByDesc('id')->first();
            if (! $session) return;
            // Only the conversion holds a one-way business reference; anonymous sessions are not enriched with identity.
            $this->collect([...$valid->validated(), 'event_uuid' => (string) Str::uuid(), 'event_type' => $type,
                'service_slug' => DB::table('site_analytics_events')->where('session_id', $session->id)->whereNotNull('service_slug')->orderByDesc('id')->value('service_slug'),
            ], $type.':'.$recordId);
        } catch (\Throwable $e) {
            Log::warning('site_analytics.conversion_failed', ['exception_type' => get_class($e)]);
        }
    }
}
