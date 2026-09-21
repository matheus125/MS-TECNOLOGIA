<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\SupportTicket\SupportTicketRequest;
use App\Models\Client;
use App\Models\ClientActivity;
use App\Models\SystemSetting;
use App\Models\SupportTicket;
use App\Models\SupportQueue;
use App\Models\SupportTicketAttachment;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Services\StatusTransitionService;
use App\Services\PlanLimitService;
use App\Services\SupportSlaService;

class SupportTicketController extends ApiController
{
    public function index(Request $request)
    {
        $query = SupportTicket::query()->with(['client', 'assignee'])->latest();

        if ($request->user()->role === 'cliente') {
            $clientIds = Client::where('user_id', $request->user()->id)->pluck('id');
            $query->whereIn('client_id', $clientIds);
        } elseif ($request->user()->role === 'funcionario') {
            $query->where('assigned_to', $request->user()->id);
        }

        $query->when($request->filled('q'), function ($query) use ($request): void {
            $term = '%'.$request->string('q')->toString().'%';
            $query->where(fn ($query) => $query
                ->where('title', 'like', $term)
                ->orWhere('description', 'like', $term)
                ->orWhere('category', 'like', $term));
        });
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('priority'), fn ($query) => $query->where('priority', $request->string('priority')));
        $query->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->integer('client_id')));
        $query->when($request->filled('assigned_to'), fn ($query) => $query->where('assigned_to', $request->integer('assigned_to')));
        $query->when($request->filled('sla_status'), fn ($query) => $query->where('sla_status', $request->string('sla_status')));
        $query->when($request->boolean('late'), fn ($query) => $query->where('sla_status', 'late'));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(SupportTicketRequest $request, PlanLimitService $limits)
    {
        if ($request->user()->tenant_id) $limits->assertWithinLimit($request->user()->tenant_id, 'tickets');
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['opened_at'] = now();
        $data['priority'] = $data['priority'] ?? SystemSetting::valueFor('default_ticket_priority', 'medium');
        $data['status'] = $data['status'] ?? 'open';
        $data['origin'] = $data['origin'] ?? ($request->user()->role === 'cliente' ? 'portal' : 'interno');
        $data['number'] = $data['number'] ?? 'CH-'.now()->format('Y').'-'.str_pad((string) ((SupportTicket::max('id') ?? 0) + 1), 6, '0', STR_PAD_LEFT);
        unset($data['attachments'], $data['status_comment']);
        app(SupportSlaService::class)->applyToNewTicket($data);

        if ($request->user()->role === 'cliente') {
            $data['client_id'] = Client::firstOrCreate([
                'user_id' => $request->user()->id,
            ], [
                'name' => $request->user()->name,
                'email' => $request->user()->email,
            ])->id;
        }

        $ticket = SupportTicket::create($data);
        SupportQueue::create([
            'ticket_id' => $ticket->id,
            'client_id' => $ticket->client_id,
            'priority' => $ticket->priority,
            'status' => 'waiting',
            'position' => (SupportQueue::where('status', 'waiting')->max('position') ?? 0) + 1,
            'entered_at' => now(),
        ]);
        $ticket->statusHistories()->create([
            'old_status' => null,
            'new_status' => $ticket->status,
            'changed_by' => $request->user()->id,
            'comment' => 'Chamado aberto.',
            'created_at' => now(),
        ]);
        $this->storeAttachments($request, $ticket);
        $this->clientActivity($request, $ticket, 'Chamado criado', 'ticket');

        Log::info('Chamado criado.', ['ticket_id' => $ticket->id, 'user_id' => $request->user()->id]);
        $this->audit($request, 'create_ticket', 'support_tickets', "Chamado {$ticket->title} criado.");
        app(NotificationService::class)->notifyRoles(
            ['admin', 'suporte'],
            'Novo chamado',
            "O chamado {$ticket->title} foi aberto.",
            'support',
            'support_tickets',
            $ticket,
            $ticket->client?->user?->tenant_id,
        );

        return $this->created($ticket, 'Chamado aberto com sucesso.');
    }

    public function show(Request $request, SupportTicket $supportTicket)
    {
        $this->authorizeTicket($request, $supportTicket);

        $supportTicket->load([
            'client',
            'messages.user',
            'messages.attachments',
            'attachments.uploader',
            'statusHistories.user',
            'assignee',
            'sla',
            'articles',
        ]);

        if ($request->user()->role === 'cliente') {
            $visibleMessages = $supportTicket->messages
                ->where('is_internal', false)
                ->values();
            $visibleMessageIds = $visibleMessages->pluck('id');
            $visibleAttachments = $supportTicket->attachments
                ->filter(fn ($attachment) => $attachment->message_id === null || $visibleMessageIds->contains($attachment->message_id))
                ->values();

            $supportTicket->setRelation('messages', $visibleMessages);
            $supportTicket->setRelation('attachments', $visibleAttachments);
        }

        return $this->ok($supportTicket);
    }

    public function update(SupportTicketRequest $request, SupportTicket $supportTicket)
    {
        $this->authorizeTicket($request, $supportTicket);
        $data = $request->validated();
        $statusComment = $data['status_comment'] ?? null;
        unset($data['attachments'], $data['status_comment']);

        if (($data['status'] ?? null) === 'closed' && empty($data['closed_at'])) {
            $data['closed_at'] = now();
        }

        $oldStatus = $supportTicket->status;
        if (isset($data['status'])) {
            app(StatusTransitionService::class)->assert('support_ticket', $oldStatus, $data['status']);
        }
        $old = $supportTicket->toArray();
        $supportTicket->update($data);

        if (($data['status'] ?? null) && $oldStatus !== $supportTicket->status) {
            $supportTicket->statusHistories()->create([
                'old_status' => $oldStatus,
                'new_status' => $supportTicket->status,
                'changed_by' => $request->user()->id,
                'comment' => $statusComment,
                'created_at' => now(),
            ]);

            if ($supportTicket->client?->user && $supportTicket->client->user_id !== $request->user()->id) {
                app(NotificationService::class)->notifyUser(
                    $supportTicket->client->user,
                    'Status do chamado alterado',
                    "O chamado {$supportTicket->title} mudou para {$supportTicket->status}.",
                    'support',
                    'support_tickets',
                    $supportTicket,
                );
            }
        }

        app(SupportSlaService::class)->refreshTicket($supportTicket->fresh());
        $this->audit($request, 'update_ticket', 'support_tickets', "Chamado {$supportTicket->id} atualizado.", $old, $supportTicket->fresh()->toArray(), 'support_ticket', $supportTicket->id);

        return $this->ok($supportTicket, 'Chamado atualizado com sucesso.');
    }

    public function addMessage(Request $request, SupportTicket $supportTicket)
    {
        $this->authorizeTicket($request, $supportTicket);
        $data = $request->validate([
            'message' => ['required', 'string'],
            'is_internal' => ['sometimes', 'boolean'],
            'attachments.*' => ['nullable', 'file', 'max:20480', 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,txt,zip'],
        ]);

        if ($request->user()->role === 'cliente') {
            $data['is_internal'] = false;
        }

        $message = $supportTicket->messages()->create([
            'message' => $data['message'],
            'is_internal' => $data['is_internal'] ?? false,
            'user_id' => $request->user()->id,
        ]);

        $this->storeAttachments($request, $supportTicket, $message->id);

        if (! $message->is_internal && $request->user()->role !== 'cliente' && ! $supportTicket->first_response_at) {
            $supportTicket->update(['first_response_at' => now()]);
            app(SupportSlaService::class)->refreshTicket($supportTicket->fresh());
        }

        Log::info('Mensagem de chamado registrada.', [
            'ticket_id' => $supportTicket->id,
            'message_id' => $message->id,
            'user_id' => $request->user()->id,
            'is_internal' => $message->is_internal,
        ]);
        $this->audit($request, 'reply_ticket', 'support_tickets', "Mensagem adicionada ao chamado {$supportTicket->id}.");

        if (! $message->is_internal && $supportTicket->client?->user_id && $supportTicket->client->user_id !== $request->user()->id) {
            app(NotificationService::class)->notifyUser(
                $supportTicket->client->user,
                'Chamado respondido',
                "Seu chamado {$supportTicket->title} recebeu uma nova resposta.",
                'support',
                'support_tickets',
                $supportTicket,
            );
        }

        if (! $message->is_internal && $request->user()->role === 'cliente') {
            $users = User::query()
                ->whereIn('role', ['admin', 'suporte'])
                ->where('status', 'active')
                ->when($supportTicket->assigned_to, fn ($query) => $query->orWhereKey($supportTicket->assigned_to))
                ->get();

            app(NotificationService::class)->notifyUsers(
                $users,
                'Resposta de cliente',
                "O cliente respondeu o chamado {$supportTicket->title}.",
                'support',
                'support_tickets',
                $supportTicket,
            );
        }
        $this->clientActivity($request, $supportTicket, 'Mensagem no chamado', 'ticket');

        return $this->created($message, 'Mensagem registrada com sucesso.');
    }

    public function addAttachment(Request $request, SupportTicket $supportTicket)
    {
        $this->authorizeTicket($request, $supportTicket);
        $request->validate([
            'file' => ['required', 'file', 'max:20480', 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,txt,zip'],
            'message_id' => ['nullable', 'exists:support_ticket_messages,id'],
        ]);

        if ($request->filled('message_id')) {
            abort_unless($supportTicket->messages()->whereKey($request->integer('message_id'))->exists(), 422, 'A mensagem não pertence ao chamado.');
        }

        $attachment = $this->storeAttachment($request, $supportTicket, $request->integer('message_id') ?: null);
        $this->audit($request, 'upload_ticket_attachment', 'support_tickets', "Anexo {$attachment->id} enviado ao chamado {$supportTicket->id}.");

        return $this->created($attachment, 'Anexo enviado com sucesso.');
    }

    public function downloadAttachment(Request $request, SupportTicketAttachment $attachment)
    {
        $this->authorizeTicket($request, $attachment->ticket);
        if ($request->user()->role === 'cliente' && $attachment->message_id !== null) {
            abort_if($attachment->message?->is_internal === true, 403, 'Acesso não autorizado.');
        }
        abort_unless(Storage::disk('local')->exists($attachment->file_path), 404, 'Arquivo não encontrado.');

        $this->audit($request, 'download_ticket_attachment', 'support_tickets', "Anexo {$attachment->id} baixado.");

        return Storage::disk('local')->download($attachment->file_path, $attachment->file_name);
    }

    private function storeAttachments(Request $request, SupportTicket $ticket, ?int $messageId = null): void
    {
        foreach ($request->file('attachments', []) as $file) {
            $this->storeAttachmentFromFile($request, $ticket, $file, $messageId);
        }
    }

    private function storeAttachment(Request $request, SupportTicket $ticket, ?int $messageId = null): SupportTicketAttachment
    {
        return $this->storeAttachmentFromFile($request, $ticket, $request->file('file'), $messageId);
    }

    private function storeAttachmentFromFile(Request $request, SupportTicket $ticket, mixed $file, ?int $messageId = null): SupportTicketAttachment
    {
        return SupportTicketAttachment::create([
            'tenant_id' => $ticket->tenant_id,
            'ticket_id' => $ticket->id,
            'message_id' => $messageId,
            'uploaded_by' => $request->user()->id,
            'file_path' => $file->store('support-ticket-attachments', 'local'),
            'file_name' => $file->getClientOriginalName(),
            'file_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
        ]);
    }

    private function authorizeTicket(Request $request, SupportTicket $ticket): void
    {
        if ($request->user()->role === 'funcionario') {
            abort_if($ticket->assigned_to !== $request->user()->id, 403, 'Acesso não autorizado.');
            return;
        }

        if ($request->user()->role !== 'cliente') {
            return;
        }

        $clientIds = Client::where('user_id', $request->user()->id)->pluck('id');
        abort_if(! $clientIds->contains($ticket->client_id), 403, 'Acesso não autorizado.');
    }

    private function clientActivity(Request $request, SupportTicket $ticket, string $title, string $type): void
    {
        if (! $ticket->client_id) {
            return;
        }

        ClientActivity::create([
            'client_id' => $ticket->client_id,
            'user_id' => $request->user()?->id,
            'type' => $type,
            'title' => $title,
            'description' => $ticket->title,
            'related_type' => 'support_ticket',
            'related_id' => $ticket->id,
            'created_at' => now(),
        ]);
    }
}
