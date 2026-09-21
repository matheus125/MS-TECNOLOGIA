<?php

namespace App\Http\Controllers\Api;

use App\Models\WhatsappMessage;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WhatsappMessageController extends ApiController
{
    public function __construct(private readonly WhatsappService $whatsapp)
    {
    }

    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'financeiro', 'suporte'), 403, 'Acesso não autorizado.');

        return $this->ok(WhatsappMessage::latest()->paginate($request->integer('per_page', 20)));
    }

    public function send(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'financeiro', 'suporte'), 403, 'Acesso não autorizado.');

        $data = $request->validate([
            'client_id' => ['nullable', 'exists:clients,id'],
            'phone' => ['required', 'string', 'max:30'],
            'message' => ['required', 'string', 'max:2000'],
            'type' => ['nullable', Rule::in(['invoice', 'ticket', 'contract', 'reminder', 'support', 'custom'])],
        ]);

        $message = $this->whatsapp->markPrepared($this->whatsapp->queueMessage([
            ...$data,
            'user_id' => $request->user()->id,
            'tenant_id' => $request->user()->tenant_id,
            'idempotency_key' => $request->header('Idempotency-Key'),
        ]));
        $message = $this->whatsapp->dispatch($message);
        $this->audit($request, 'send_whatsapp', 'communication', 'Mensagem WhatsApp preparada.', relatedType: WhatsappMessage::class, relatedId: $message->id);

        $messageText = $message->status === 'sent'
            ? 'Mensagem WhatsApp enviada ao provedor configurado.'
            : ($message->status === 'failed' ? 'Falha no envio da mensagem WhatsApp.' : 'Mensagem WhatsApp preparada; envio externo ainda não confirmado.');

        return $this->created($message, $messageText);
    }
}
