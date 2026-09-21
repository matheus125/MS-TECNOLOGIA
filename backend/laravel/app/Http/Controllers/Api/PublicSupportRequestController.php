<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\PublicSupportRequest\PublicSupportRequestRequest;
use App\Models\Client;
use App\Models\PublicSupportRequest;
use App\Models\SupportTicket;
use Illuminate\Http\Request;

class PublicSupportRequestController extends ApiController
{
    public function index(Request $request)
    {
        $query = PublicSupportRequest::query()->with('convertedTicket')->latest();
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function show(PublicSupportRequest $publicSupportRequest)
    {
        return $this->ok($publicSupportRequest->load('convertedTicket'));
    }

    public function update(PublicSupportRequestRequest $request, PublicSupportRequest $publicSupportRequest)
    {
        $publicSupportRequest->update($request->validated());
        $this->audit($request, 'update_public_support_request', 'support', "Solicitação pública {$publicSupportRequest->id} atualizada.");

        return $this->ok($publicSupportRequest, 'Solicitação atualizada.');
    }

    public function convertTicket(Request $request, PublicSupportRequest $publicSupportRequest)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte'), 403, 'Acesso não autorizado.');
        if ($publicSupportRequest->converted_ticket_id) {
            return $this->ok($publicSupportRequest->convertedTicket, 'Solicitação já convertida em chamado.');
        }
        $client = Client::where('email', $publicSupportRequest->email)->first();
        abort_unless($client, 422, 'Cliente não encontrado para este e-mail.');

        $ticket = SupportTicket::create([
            'tenant_id' => $client->tenant_id,
            'client_id' => $client->id,
            'user_id' => $client->user_id,
            'title' => $publicSupportRequest->subject,
            'description' => $publicSupportRequest->message,
            'priority' => 'medium',
            'status' => 'open',
            'category' => 'public_request',
            'opened_at' => now(),
        ]);
        $publicSupportRequest->update(['status' => 'converted', 'converted_ticket_id' => $ticket->id]);
        $this->audit($request, 'convert_public_support_request', 'support', "Solicitação {$publicSupportRequest->id} convertida no chamado {$ticket->id}.");

        return $this->created($ticket, 'Solicitação convertida em chamado.');
    }
}
