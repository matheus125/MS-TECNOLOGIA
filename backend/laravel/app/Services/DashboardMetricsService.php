<?php

namespace App\Services;

use App\Models\ClientPipeline;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\SupportTicket;
use Illuminate\Support\Carbon;

class DashboardMetricsService
{
    public function calculate(?string $from = null, ?string $to = null): array
    {
        $start = $from ? Carbon::parse($from)->startOfDay() : now()->startOfMonth();
        $end = $to ? Carbon::parse($to)->endOfDay() : now()->endOfMonth();
        $period = ['from' => $start->toDateString(), 'to' => $end->toDateString()];
        $base = fn (string $source, string $formula, mixed $value, array $states = []) => ['value' => $value, 'source' => $source, 'formula' => $formula, 'period' => $period, 'filter' => ['tenant' => 'current'], 'states' => $states, 'updated_at' => now()->toISOString()];

        $leads = Lead::whereBetween('created_at', [$start, $end]);
        $pipeline = ClientPipeline::whereBetween('created_at', [$start, $end]);
        $invoices = Invoice::whereBetween('created_at', [$start, $end]);
        $payments = Payment::where('status', 'confirmed')->whereBetween('payment_date', [$start, $end]);
        $tickets = SupportTicket::whereBetween('created_at', [$start, $end]);
        $leadTotal = (clone $leads)->count();
        $converted = (clone $leads)->whereNotNull('converted_client_id')->count();
        $openPipeline = (clone $pipeline)->where('status', 'open');
        $invoiceTotal = (clone $invoices)->sum('amount');
        $received = (clone $payments)->sum('amount');
        $firstResponse = (clone $tickets)->whereNotNull('opened_at')->whereNotNull('first_response_at')->get()->avg(fn ($ticket) => $ticket->opened_at->diffInMinutes($ticket->first_response_at));
        $resolution = (clone $tickets)->whereNotNull('opened_at')->whereNotNull('closed_at')->get()->avg(fn ($ticket) => $ticket->opened_at->diffInMinutes($ticket->closed_at));
        $slaTotal = (clone $tickets)->whereIn('sla_status', ['on_time', 'warning', 'late'])->count();
        $slaOnTime = (clone $tickets)->where('sla_status', 'on_time')->count();

        return [
            'period' => $period,
            'commercial' => [
                'leads' => $base('leads.created_at', 'count(leads)', $leadTotal),
                'conversion_rate' => $base('leads.converted_client_id', 'converted_leads / total_leads * 100', $leadTotal ? round($converted / $leadTotal * 100, 2) : 0, ['converted']),
                'pipeline' => $base('client_pipeline.estimated_value', 'sum(open estimated_value)', (float) (clone $openPipeline)->sum('estimated_value'), ['open']),
                'weighted_pipeline' => $base('client_pipeline.estimated_value,probability', 'sum(estimated_value * probability / 100)', (float) (clone $openPipeline)->get()->sum(fn ($row) => (float) $row->estimated_value * ((float) $row->probability / 100)), ['open']),
                'average_ticket' => $base('invoices.amount', 'sum(invoice amount) / count(invoices)', (float) ((clone $invoices)->count() ? $invoiceTotal / (clone $invoices)->count() : 0), ['issued']),
                'losses' => $base('client_pipeline.status', 'count(status=lost)', (clone $pipeline)->where('status', 'lost')->count(), ['lost']),
            ],
            'financial' => [
                'sold' => $base('invoices.amount', 'sum(invoice amount)', (float) $invoiceTotal, ['pending', 'paid', 'overdue']),
                'invoiced' => $base('invoices.amount', 'count(invoices)', (clone $invoices)->count(), ['pending', 'paid', 'overdue']),
                'received' => $base('payments.amount', 'sum(confirmed payments)', (float) $received, ['confirmed']),
                'pending' => $base('invoices.amount', 'sum(pending amounts)', (float) (clone $invoices)->where('status', 'pending')->sum('amount'), ['pending']),
                'overdue' => $base('invoices.amount', 'sum(overdue amounts)', (float) (clone $invoices)->where('status', 'overdue')->sum('amount'), ['overdue']),
            ],
            'support' => [
                'volume' => $base('support_tickets.created_at', 'count(tickets)', (clone $tickets)->count()),
                'first_response_minutes' => $base('support_tickets.opened_at,first_response_at', 'avg(first_response - opened)', $firstResponse !== null ? round($firstResponse, 2) : null),
                'resolution_minutes' => $base('support_tickets.opened_at,closed_at', 'avg(closed - opened)', $resolution !== null ? round($resolution, 2) : null, ['closed']),
                'sla_compliance_rate' => $base('support_tickets.sla_status', 'on_time / tickets_with_sla * 100', $slaTotal ? round($slaOnTime / $slaTotal * 100, 2) : null, ['on_time', 'warning', 'late']),
                'csat' => $base('service_ratings.rating', 'avg(rating)', null, ['source_not_available']),
            ],
        ];
    }
}
