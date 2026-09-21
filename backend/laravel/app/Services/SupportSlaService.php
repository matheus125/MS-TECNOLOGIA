<?php

namespace App\Services;

use App\Models\SupportSla;
use App\Models\SupportTicket;

class SupportSlaService
{
    public function applyToNewTicket(array &$data): void
    {
        $sla = SupportSla::where('priority', $data['priority'])->where('status', 'active')->first();
        if (! $sla) {
            return;
        }

        $openedAt = now();
        $data['sla_id'] = $sla->id;
        $data['due_response_at'] = $openedAt->copy()->addMinutes($sla->response_time_minutes);
        $data['due_resolution_at'] = $openedAt->copy()->addMinutes($sla->resolution_time_minutes);
        $data['sla_status'] = 'on_time';
    }

    public function refreshTicket(SupportTicket $ticket): void
    {
        if (! $ticket->due_resolution_at) {
            return;
        }

        $status = 'on_time';
        if ((! $ticket->first_response_at && $ticket->due_response_at?->isPast()) || $ticket->due_resolution_at->isPast()) {
            $status = 'late';
        } elseif ((! $ticket->first_response_at && $ticket->due_response_at?->between(now(), now()->addMinutes(30))) || $ticket->due_resolution_at->between(now(), now()->addMinutes(60))) {
            $status = 'warning';
        }

        if (in_array($ticket->status, ['closed', 'cancelled', 'resolved'], true)) {
            $status = $ticket->sla_status === 'late' ? 'late' : 'on_time';
        }

        if ($ticket->sla_status !== $status) {
            $ticket->update(['sla_status' => $status]);
        }
    }

    public function refreshOpenTickets(): int
    {
        $updated = 0;
        SupportTicket::whereNotIn('status', ['closed', 'cancelled', 'resolved'])
            ->whereNotNull('due_resolution_at')
            ->chunkById(200, function ($tickets) use (&$updated): void {
                foreach ($tickets as $ticket) {
                    $before = $ticket->sla_status;
                    $this->refreshTicket($ticket);
                    $updated += $before !== $ticket->fresh()->sla_status ? 1 : 0;
                }
            });

        return $updated;
    }
}
