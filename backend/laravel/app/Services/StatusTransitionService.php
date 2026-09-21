<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;

class StatusTransitionService
{
    private const MAP = [
        'support_ticket' => [
            'open' => ['in_progress', 'waiting_customer', 'resolved', 'closed', 'cancelled'],
            'in_progress' => ['waiting_customer', 'resolved', 'closed', 'cancelled'],
            'waiting_customer' => ['in_progress', 'resolved', 'closed', 'cancelled'],
            'resolved' => ['closed', 'in_progress'],
            'closed' => ['in_progress'],
            'cancelled' => [],
        ],
        'appointment' => [
            'scheduled' => ['in_progress', 'completed', 'cancelled', 'missed'],
            'in_progress' => ['completed', 'cancelled'],
            'completed' => [], 'cancelled' => [], 'missed' => [],
        ],
        'employee_task' => [
            'draft' => ['pending', 'cancelled'],
            'pending' => ['in_progress', 'blocked', 'waiting_third_party', 'cancelled'],
            'in_progress' => ['blocked', 'waiting_third_party', 'completed', 'cancelled'],
            'blocked' => ['pending', 'in_progress', 'cancelled'],
            'waiting_third_party' => ['pending', 'in_progress', 'cancelled'],
            'completed' => ['in_progress'],
            'cancelled' => [],
        ],
        'service_order' => [
            'open' => ['scheduled', 'in_progress', 'cancelled'],
            'scheduled' => ['in_progress', 'cancelled'],
            'in_progress' => ['completed', 'cancelled'],
            'completed' => ['accepted'],
            'accepted' => [],
            'cancelled' => [],
        ],
        'service_project' => [
            'planned' => ['active', 'cancelled'],
            'active' => ['paused', 'completed', 'cancelled'],
            'paused' => ['active', 'cancelled'],
            'completed' => [],
            'cancelled' => [],
        ],
        'recurring_service' => [
            'active' => ['paused', 'cancelled'],
            'paused' => ['active', 'cancelled'],
            'cancelled' => [],
        ],
        'proposal' => [
            'draft' => ['sent', 'cancelled'],
            'sent' => ['approved', 'rejected', 'expired', 'cancelled'],
            'approved' => [], 'rejected' => [], 'expired' => [], 'cancelled' => [],
        ],
        'contract' => [
            'draft' => ['awaiting_acceptance', 'cancelled'],
            'awaiting_acceptance' => ['active', 'cancelled'],
            'active' => ['suspended', 'closed', 'expired', 'cancelled'],
            'suspended' => ['active', 'closed', 'cancelled'],
            'expired' => [], 'closed' => [], 'cancelled' => [],
        ],
        'pipeline' => [
            'lead' => ['contacted', 'proposal_sent', 'negotiation', 'won', 'lost'],
            'contacted' => ['proposal_sent', 'negotiation', 'won', 'lost'],
            'proposal_sent' => ['negotiation', 'won', 'lost'],
            'negotiation' => ['won', 'lost'], 'won' => [], 'lost' => ['negotiation'],
        ],
        'lead' => [
            'new' => ['contacted', 'qualified', 'lost', 'cancelled'],
            'contacted' => ['qualified', 'proposal_sent', 'lost', 'cancelled'],
            'qualified' => ['proposal_sent', 'lost', 'cancelled'],
            'proposal_sent' => ['converted', 'lost', 'cancelled'],
            'converted' => [], 'lost' => [], 'cancelled' => [],
        ],
        'quote' => [
            'draft' => ['sent', 'cancelled'], 'sent' => ['approved', 'rejected', 'expired', 'cancelled'],
            'approved' => [], 'rejected' => [], 'expired' => [], 'cancelled' => [],
        ],
    ];

    public function assert(string $domain, ?string $from, string $to): void
    {
        if ($from === null || $from === $to) {
            return;
        }
        if (! in_array($to, self::MAP[$domain][$from] ?? [], true)) {
            throw ValidationException::withMessages(['status' => "Transição inválida de {$from} para {$to}."]);
        }
    }
}
