<?php

namespace App\Http\Controllers\Api;

use App\Services\SiteAnalytics\Collector;
use App\Services\SiteAnalytics\Reports;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;

class SiteAnalyticsController extends ApiController
{
    public function config()
    {
        return $this->ok(['enabled' => (bool) config('site_analytics.enabled'), 'session_timeout' => max(1, config('site_analytics.session_timeout')), 'visitor_ttl_days' => max(1, config('site_analytics.raw_retention_days'))]);
    }
    public function store(Request $request, Collector $collector)
    {
        $validator = Validator::make($request->all(), [
            'event_uuid' => 'required|uuid', 'visitor_id' => 'required|uuid', 'session_id' => 'required|uuid',
            'consent' => ['required', 'accepted'], 'event_type' => ['required', Rule::in(Collector::EVENTS)],
            'path' => 'required|string|max:512', 'occurred_at' => 'required|date',
            'referrer' => 'nullable|string|max:512', 'device_type' => ['required', Rule::in(['desktop', 'mobile', 'tablet', 'other'])],
            'service_slug' => ['nullable', 'required_if:event_type,service_view', Rule::in(config('site_analytics.services'))],
            'cta_id' => ['nullable', 'required_if:event_type,cta_click', 'string', 'max:80', Rule::in(config('site_analytics.ctas'))],
            'search_term' => 'nullable|required_if:event_type,search|string|max:80',
            'results_count' => 'nullable|required_if:event_type,search|integer|min:0|max:100000',
            'utm_source' => 'nullable|string|max:100', 'utm_medium' => 'nullable|string|max:100',
            'utm_campaign' => 'nullable|string|max:100', 'utm_content' => 'nullable|string|max:100', 'utm_term' => 'nullable|string|max:100',
        ]);
        if ($validator->fails()) {
            Cache::add('site_analytics:rejected_validation', 0, 86400);
            Cache::increment('site_analytics:rejected_validation');
        }
        $data = $validator->validate();
        // Drop sensitive searches entirely, including their count.
        if ($data['event_type'] === 'search' && ! \App\Services\SiteAnalytics\Privacy::text($data['search_term'])) return response()->noContent();
        $collector->collect($data);
        return response()->noContent(202);
    }
    private function filters(Request $request): array
    {
        $data = $request->validate([
            'from' => 'required|date_format:Y-m-d', 'to' => 'required|date_format:Y-m-d|after_or_equal:from|before_or_equal:today',
            'path' => 'nullable|string|max:200', 'service_slug' => ['nullable', Rule::in(config('site_analytics.services'))],
            'source' => 'nullable|string|max:120', 'utm_campaign' => 'nullable|string|max:100',
            'device_type' => ['nullable', Rule::in(['desktop', 'mobile', 'tablet', 'other'])],
            'event_type' => ['nullable', Rule::in([...Collector::EVENTS, ...Collector::CONVERSIONS])],
        ]);
        abort_if(Carbon::parse($data['from'])->lt(today()->subDays(config('site_analytics.raw_retention_days') - 1)), 422, 'Período fora da retenção detalhada.');
        return array_filter($data, fn ($v) => $v !== null && $v !== '');
    }
    public function report(Request $request, Reports $reports)
    {
        return $this->ok($reports->cached($this->filters($request)));
    }
    public function history(Request $request)
    {
        $filters = $request->validate(['from' => 'required|date_format:Y-m-d', 'to' => 'required|date_format:Y-m-d|after_or_equal:from|before_or_equal:today']);
        abort_if(Carbon::parse($filters['from'])->lt(today()->subDays(config('site_analytics.aggregate_retention_days'))), 422);
        return $this->ok(\Illuminate\Support\Facades\DB::table('site_analytics_daily_stats')->whereBetween('date', [$filters['from'], $filters['to']])->orderBy('date')->get());
    }
    public function export(Request $request, Reports $reports)
    {
        $data = $reports->cached($this->filters($request));
        $this->audit($request, 'export', 'site_analytics', 'Exportação agregada de Inteligência do Site.');
        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['pagina', 'visualizacoes', 'sessoes', 'contatos', 'orcamentos', 'suporte', 'taxa_conversao'], ';', '"', '');
            foreach ($data['pages'] as $row) {
                fputcsv($out, [$row->path, $row->views, $row->sessions, $row->contacts, $row->quotes, $row->support, $row->conversion_rate], ';', '"', '');
            }
            fclose($out);
        }, 'site-analytics.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
