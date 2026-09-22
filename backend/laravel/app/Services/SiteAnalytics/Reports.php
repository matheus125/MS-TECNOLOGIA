<?php

namespace App\Services\SiteAnalytics;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class Reports
{
    private const CONVERSION_SQL = "e.event_type IN ('contact_submit','quote_submit','support_submit')";

    public function query(array $filters)
    {
        $query = DB::table('site_analytics_events as e')->join('site_analytics_sessions as s', 's.id', '=', 'e.session_id')
            ->whereBetween('e.occurred_at', [$filters['from'].' 00:00:00', $filters['to'].' 23:59:59']);
        foreach (['path', 'service_slug', 'event_type'] as $key) if (! empty($filters[$key])) $query->where('e.'.$key, $filters[$key]);
        foreach (['source', 'utm_campaign', 'device_type'] as $key) if (! empty($filters[$key])) $query->where('s.'.$key, $filters[$key]);
        return $query;
    }
    public function cached(array $filters): array
    {
        ksort($filters);
        return Cache::remember('site_analytics:global:v1:'.hash('sha256', json_encode($filters)), config('site_analytics.cache_seconds'), fn () => $this->build($filters));
    }
    public function totals($query): array
    {
        $row = (clone $query)->selectRaw("COUNT(DISTINCT s.visitor_hash) as visitors, COUNT(DISTINCT e.session_id) as sessions,
            SUM(CASE WHEN e.event_type = 'page_view' THEN 1 ELSE 0 END) as views,
            SUM(CASE WHEN ".self::CONVERSION_SQL." THEN 1 ELSE 0 END) as conversions,
            COUNT(DISTINCT CASE WHEN ".self::CONVERSION_SQL." THEN e.session_id END) as converted_sessions")->first();
        $result = array_map('intval', (array) $row);
        $result['conversion_rate'] = $result['sessions'] ? round(100 * $result['converted_sessions'] / $result['sessions'], 2) : null;
        return $result;
    }
    private function ranking($query, array $columns): array
    {
        $rows = (clone $query)->select($columns)->selectRaw("COUNT(*) as events, COUNT(DISTINCT e.session_id) as sessions,
            SUM(CASE WHEN e.event_type = 'page_view' THEN 1 ELSE 0 END) as views,
            SUM(CASE WHEN e.event_type = 'service_view' THEN 1 ELSE 0 END) as service_views,
            SUM(CASE WHEN e.event_type = 'cta_click' THEN 1 ELSE 0 END) as clicks,
            SUM(CASE WHEN e.event_type = 'contact_submit' THEN 1 ELSE 0 END) as contacts,
            SUM(CASE WHEN e.event_type = 'quote_submit' THEN 1 ELSE 0 END) as quotes,
            SUM(CASE WHEN e.event_type = 'support_submit' THEN 1 ELSE 0 END) as support,
            SUM(CASE WHEN ".self::CONVERSION_SQL." THEN 1 ELSE 0 END) as conversions,
            COUNT(DISTINCT CASE WHEN ".self::CONVERSION_SQL." THEN e.session_id END) as converted_sessions")
            ->groupBy($columns)->orderByDesc('events')->limit(100)->get();
        return $rows->map(function ($row) {
            $row->conversion_rate = $row->sessions ? round(100 * $row->converted_sessions / $row->sessions, 2) : null;
            return $row;
        })->all();
    }
    public function build(array $filters): array
    {
        $q = $this->query($filters);
        $overview = $this->totals($q);
        $days = Carbon::parse($filters['from'])->diffInDays(Carbon::parse($filters['to'])) + 1;
        $previousFilters = [...$filters, 'from' => Carbon::parse($filters['from'])->subDays($days)->toDateString(), 'to' => Carbon::parse($filters['from'])->subDay()->toDateString()];
        $previous = Carbon::parse($previousFilters['from'])->lt(today()->subDays(config('site_analytics.raw_retention_days') - 1)) ? null : $this->totals($this->query($previousFilters));
        $change = [];
        foreach (['visitors', 'sessions', 'views', 'conversions'] as $key) $change[$key] = $previous && $previous[$key] > 0 ? round(100 * ($overview[$key] - $previous[$key]) / $previous[$key], 1) : null;
        $daily = (clone $q)->selectRaw("DATE(e.occurred_at) as date, COUNT(DISTINCT s.visitor_hash) as visitors, COUNT(DISTINCT e.session_id) as sessions,
            SUM(CASE WHEN e.event_type = 'page_view' THEN 1 ELSE 0 END) as views,
            SUM(CASE WHEN ".self::CONVERSION_SQL." THEN 1 ELSE 0 END) as conversions")
            ->groupByRaw('DATE(e.occurred_at)')->orderBy('date')->get()->keyBy('date');
        $traffic = [];
        for ($d = Carbon::parse($filters['from']); $d->lte(Carbon::parse($filters['to'])); $d->addDay()) {
            $traffic[] = $daily->get($d->toDateString()) ?? (object) ['date' => $d->toDateString(), 'visitors' => 0, 'sessions' => 0, 'views' => 0, 'conversions' => 0];
        }
        $pages = $this->ranking($q, ['e.path']);
        usort($pages, fn ($a, $b) => $b->views <=> $a->views);
        $services = $this->ranking((clone $q)->whereNotNull('e.service_slug'), ['e.service_slug']);
        usort($services, fn ($a, $b) => $b->service_views <=> $a->service_views);
        $sources = $this->ranking($q, ['s.source']);
        $campaigns = $this->ranking((clone $q)->whereNotNull('s.utm_campaign'), ['s.utm_campaign', 's.utm_source', 's.utm_medium']);
        $devices = $this->ranking($q, ['s.device_type']);
        // Assisted conversions: confirmed later in the same session and within selected dates.
        $assisted = "(SELECT COUNT(*) FROM site_analytics_events c WHERE c.session_id = e.session_id AND c.id > e.id AND c.event_type IN ('contact_submit','quote_submit','support_submit') AND c.occurred_at <= ?)";
        $ctas = (clone $q)->where('e.event_type', 'cta_click')->select('e.cta_id', 'e.path')
            ->selectRaw("COUNT(*) as clicks, COUNT(DISTINCT CASE WHEN $assisted > 0 THEN e.session_id END) as assisted_sessions", [$filters['to'].' 23:59:59'])
            ->groupBy('e.cta_id', 'e.path')->orderByDesc('clicks')->limit(100)->get()->all();
        $searches = (clone $q)->where('e.event_type', 'search')->whereNotNull('e.search_term')->select('e.search_term')
            ->selectRaw("COUNT(*) as searches, SUM(CASE WHEN e.results_count = 0 THEN 1 ELSE 0 END) as no_results, SUM(e.results_count) as results,
                COUNT(DISTINCT CASE WHEN $assisted > 0 THEN e.session_id END) as assisted_sessions", [$filters['to'].' 23:59:59'])
            ->groupBy('e.search_term')->orderByDesc('searches')->limit(100)->get()->all();
        $eligible = (clone $q)->select('e.session_id')->distinct();
        $exits = DB::table('site_analytics_sessions')->whereIn('id', $eligible)
            ->where('last_activity_at', '<', now()->subMinutes(config('site_analytics.session_timeout')))
            ->whereBetween('last_activity_at', [$filters['from'].' 00:00:00', $filters['to'].' 23:59:59'])
            ->select('exit_page')->selectRaw('COUNT(*) as sessions')->groupBy('exit_page')->orderByDesc('sessions')->limit(100)->get()->all();
        $funnel = $this->funnel($filters);
        $journeys = $this->journeys($filters);
        $conversion_journeys = $this->journeys($filters, true);
        $insights = [];
        if (($services[0]->service_views ?? 0) >= 5) $insights[] = $services[0]->service_slug.' foi o serviço mais visualizado: '.$services[0]->service_views.' visualizações.';
        if (($ctas[0]->clicks ?? 0) >= 5) $insights[] = $ctas[0]->cta_id.' foi o CTA mais utilizado: '.$ctas[0]->clicks.' cliques.';
        $bestSource = collect($sources)->sortByDesc('conversions')->first();
        if (($bestSource->conversions ?? 0) >= 3) $insights[] = $bestSource->source.' foi a origem com mais conversões: '.$bestSource->conversions.'.';
        $campaign = collect($campaigns)->sortByDesc('conversions')->first();
        if (($campaign->conversions ?? 0) >= 3) $insights[] = 'Campanha '.$campaign->utm_campaign.' gerou '.$campaign->conversions.' conversões confirmadas.';
        $bestService = collect($services)->filter(fn ($s) => $s->sessions >= 10 && $s->converted_sessions >= 3)->sortByDesc('conversion_rate')->first();
        if ($bestService) $insights[] = $bestService->service_slug.' teve a maior taxa de conversão entre serviços com pelo menos 10 sessões: '.$bestService->conversion_rate.'%.';
        $search = collect($searches)->sortByDesc('no_results')->first();
        if (($search->no_results ?? 0) >= 5) $insights[] = 'A busca por “'.$search->search_term.'” teve '.$search->no_results.' pesquisas sem resultado.';
        $topSearch = collect($searches)->first();
        if (($topSearch->searches ?? 0) >= 5) $insights[] = '“'.$topSearch->search_term.'” foi o termo mais pesquisado: '.$topSearch->searches.' buscas.';
        $quotePage = collect($pages)->sortByDesc('quotes')->first();
        $totalQuotes = collect($pages)->sum('quotes');
        if ($totalQuotes >= 5 && $quotePage) $insights[] = round(100 * $quotePage->quotes / $totalQuotes, 1).'% dos orçamentos foram enviados na página '.$quotePage->path.'.';
        $mobile = collect($devices)->firstWhere('device_type', 'mobile');
        if ($overview['sessions'] >= 10 && $mobile) $insights[] = 'Mobile representa '.round(100 * $mobile->sessions / $overview['sessions'], 1).'% das sessões.';
        if (($exits[0]->sessions ?? 0) >= 5) $insights[] = $exits[0]->exit_page.' teve mais encerramentos observáveis: '.$exits[0]->sessions.'. Isso não comprova abandono de formulário.';
        return compact('overview', 'previous', 'change', 'traffic', 'pages', 'services', 'sources', 'campaigns', 'devices', 'ctas', 'searches', 'exits', 'funnel', 'journeys', 'conversion_journeys', 'insights') + [
            'generated_at' => now()->toIso8601String(), 'scope' => 'ms-global', 'raw_retention_days' => config('site_analytics.raw_retention_days'),
            'enabled' => (bool) config('site_analytics.enabled'), 'timezone' => config('app.timezone'),
        ];
    }
    private function funnel(array $filters): array
    {
        // Ordered prefix: service -> quote CTA -> quote start -> backend-confirmed quote/lead.
        $types = ["f0.event_type = 'service_view'", "f1.event_type = 'cta_click' AND f1.cta_id LIKE '%quote%'", "f2.event_type = 'quote_start'", "f3.event_type = 'quote_submit'"];
        $labels = ['Serviço visualizado', 'CTA de orçamento', 'Orçamento iniciado', 'Orçamento e lead confirmados'];
        $base = DB::table('site_analytics_events as f0')->whereIn('f0.session_id', $this->query($filters)->select('e.session_id'))->whereRaw($types[0])
            ->whereBetween('f0.occurred_at', [$filters['from'].' 00:00:00', $filters['to'].' 23:59:59']);
        $out = [];
        foreach ($types as $i => $condition) {
            if ($i > 0) {
                $previous = 'f'.($i - 1);
                $base->join('site_analytics_events as f'.$i, function ($join) use ($i, $previous) {
                    $join->on('f'.$i.'.session_id', '=', 'f0.session_id')->on('f'.$i.'.id', '>', $previous.'.id');
                })->whereRaw($condition)->where('f'.$i.'.occurred_at', '<=', $filters['to'].' 23:59:59');
            }
            $count = (clone $base)->distinct()->count('f0.session_id');
            $out[] = ['label' => $labels[$i], 'sessions' => $count, 'rate' => $i > 0 && $out[$i - 1]['sessions'] > 0 ? round(100 * $count / $out[$i - 1]['sessions'], 1) : null];
        }
        return $out;
    }
    private function journeys(array $filters, bool $converting = false): array
    {
        // Three first observed page views; SQL aggregation never returns session identifiers.
        $q = DB::table('site_analytics_sessions as j')->whereIn('j.id', $this->query($filters)->select('e.session_id'));
        $conversion = DB::table('site_analytics_events as cv')->whereColumn('cv.session_id', 'j.id')->whereIn('cv.event_type', Collector::CONVERSIONS)
            ->whereBetween('cv.occurred_at', [$filters['from'].' 00:00:00', $filters['to'].' 23:59:59']);
        if ($converting) $q->whereExists((clone $conversion)->selectRaw('1'));
        foreach ([0, 1, 2] as $i) {
            $q->selectSub(DB::table('site_analytics_events as p')->select('p.path')->whereColumn('p.session_id', 'j.id')->where('p.event_type', 'page_view')
                ->whereBetween('p.occurred_at', [$filters['from'].' 00:00:00', $filters['to'].' 23:59:59'])
                ->when($converting, fn ($pages) => $pages->where('p.id', '<', (clone $conversion)->selectRaw('MIN(cv.id)')))->orderBy('p.id')->offset($i)->limit(1), 'p'.$i);
        }
        return DB::query()->fromSub($q, 'paths')->whereNotNull('p0')->select('p0', 'p1', 'p2')->selectRaw('COUNT(*) as sessions')
            ->groupBy('p0', 'p1', 'p2')->orderByDesc('sessions')->limit(20)->get()->map(fn ($r) => ['path' => implode(' → ', array_filter([$r->p0, $r->p1, $r->p2])), 'sessions' => $r->sessions])->all();
    }
}
