<?php

namespace App\Http\Controllers\Api;

use App\Models\Client;
use App\Models\ClientActivity;
use App\Models\DigitalAcceptance;
use App\Models\Proposal;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Models\ProposalVersion;
use App\Services\StatusTransitionService;

class ProposalController extends ApiController
{
    public function index(Request $request)
    {
        $query = Proposal::query()->with(['client', 'creator'])->latest();
        if ($request->user()->role === 'cliente') {
            $query->whereIn('client_id', Client::where('user_id', $request->user()->id)->pluck('id'));
        }
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->integer('client_id')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'comercial'), 403, 'Acesso não autorizado.');
        $data = $this->validated($request);
        $data['created_by'] = $request->user()->id;
        $data['proposal_number'] = $data['proposal_number'] ?? 'PROP-'.now()->format('YmdHis');
        $data['version'] = 1;
        $data['status'] = 'draft';
        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('proposals', 'local');
        }
        $proposal = Proposal::create($data);
        $this->activity($request, $proposal, 'Proposta criada');
        $this->notifyClient($proposal, 'Nova proposta comercial', "A proposta {$proposal->proposal_number} está disponível.");

        return $this->created($proposal->load('client'));
    }

    public function show(Request $request, Proposal $proposal)
    {
        $this->authorizeProposal($request, $proposal);

        return $this->ok($proposal->load(['client', 'creator']));
    }

    public function update(Request $request, Proposal $proposal)
    {
        abort_unless($request->user()->hasRole('admin', 'comercial'), 403, 'Acesso não autorizado.');
        abort_if($proposal->status === 'approved', 422, 'Proposta aceita não pode ser sobrescrita. Crie uma nova versão.');
        $old = $proposal->toArray();
        $data = $this->validated($request, false);
        if (isset($data['status'])) app(StatusTransitionService::class)->assert('proposal', $proposal->status, $data['status']);
        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('proposals', 'local');
        }
        DB::transaction(function () use ($proposal, $data, $request): void {
            $locked = Proposal::whereKey($proposal->id)->lockForUpdate()->firstOrFail();
            abort_if($locked->status === 'approved', 422, 'Proposta aceita não pode ser sobrescrita. Crie uma nova versão.');
            ProposalVersion::create(['proposal_id' => $locked->id, 'version' => $locked->version, 'snapshot' => $locked->toArray(), 'changed_by' => $request->user()->id]);
            $locked->update([...$data, 'version' => $locked->version + 1]);
        });
        $proposal->refresh();
        $this->audit($request, 'update_proposal', 'commercial', "Proposta {$proposal->id} atualizada.", $old, $proposal->fresh()->toArray(), 'proposal', $proposal->id);

        return $this->ok($proposal->fresh(), 'Proposta atualizada.');
    }

    public function approve(Request $request, Proposal $proposal)
    {
        $this->authorizeProposal($request, $proposal);
        DB::transaction(function () use ($proposal, $request): void {
            $locked = Proposal::whereKey($proposal->id)->lockForUpdate()->firstOrFail();
            abort_if($locked->status === 'approved', 422, 'Proposta já aprovada.');
            app(StatusTransitionService::class)->assert('proposal', $locked->status, 'approved');
            $locked->update(['status' => 'approved', 'approved_at' => now()]);
            $proposal->refresh();
        });
        $this->audit($request, 'approve_proposal', 'commercial', "Proposta {$proposal->id} aprovada.", null, $proposal->fresh()->toArray(), 'proposal', $proposal->id);
        DigitalAcceptance::firstOrCreate(
            ['related_type' => 'proposal', 'related_id' => $proposal->id, 'version' => $proposal->version, 'accepted_email' => $request->input('accepted_email', $request->user()->email)],
            [
                'user_id' => $request->user()->id,
                'client_id' => $proposal->client_id,
                'accepted_name' => $request->input('accepted_name', $request->user()->name),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'accepted_at' => now(),
                'source' => 'portal',
            ]
        );
        $this->activity($request, $proposal, 'Proposta aprovada');
        app(NotificationService::class)->notifyRoles(
            ['admin', 'comercial'],
            'Proposta aceita',
            "A proposta {$proposal->proposal_number} foi aceita.",
            'success',
            'proposals',
            $proposal,
            $proposal->client?->user?->tenant_id,
        );

        return $this->ok($proposal, 'Proposta aprovada.');
    }

    public function send(Request $request, Proposal $proposal)
    {
        abort_unless($request->user()->hasRole('admin', 'comercial'), 403, 'Acesso não autorizado.');
        DB::transaction(function () use ($proposal): void {
            $locked = Proposal::whereKey($proposal->id)->lockForUpdate()->firstOrFail();
            app(StatusTransitionService::class)->assert('proposal', $locked->status, 'sent');
            $locked->update(['status' => 'sent']);
        });
        $proposal->refresh();
        $this->audit($request, 'send_proposal', 'commercial', "Proposta {$proposal->id} enviada.", null, $proposal->toArray(), 'proposal', $proposal->id);
        return $this->ok($proposal, 'Proposta enviada.');
    }

    public function reject(Request $request, Proposal $proposal)
    {
        $this->authorizeProposal($request, $proposal);
        DB::transaction(function () use ($proposal): void {
            $locked = Proposal::whereKey($proposal->id)->lockForUpdate()->firstOrFail();
            app(StatusTransitionService::class)->assert('proposal', $locked->status, 'rejected');
            $locked->update(['status' => 'rejected', 'rejected_at' => now()]);
        });
        $proposal->refresh();
        $this->audit($request, 'reject_proposal', 'commercial', "Proposta {$proposal->id} rejeitada.", null, $proposal->toArray(), 'proposal', $proposal->id);
        $this->activity($request, $proposal, 'Proposta rejeitada');

        return $this->ok($proposal, 'Proposta rejeitada.');
    }

    public function download(Request $request, Proposal $proposal)
    {
        $this->authorizeProposal($request, $proposal);
        abort_unless($proposal->file_path && Storage::disk('local')->exists($proposal->file_path), 404, 'Arquivo não encontrado.');

        return Storage::disk('local')->download($proposal->file_path);
    }

    private function validated(Request $request, bool $creating = true): array
    {
        $required = $creating ? 'required' : 'sometimes';

        return $request->validate([
            'client_id' => [$required, 'exists:clients,id'],
            'quote_id' => ['nullable', 'exists:quotes,id'],
            'client_pipeline_id' => ['nullable', 'exists:client_pipeline,id'],
            'version' => ['nullable', 'integer', 'min:1'],
            'terms' => ['nullable', 'string'],
            'title' => [$required, 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'proposal_number' => ['nullable', 'string', 'max:80', Rule::unique('proposals')->ignore($request->route('proposal'))],
            'value' => ['nullable', 'numeric', 'min:0'],
            'valid_until' => ['nullable', 'date'],
            'status' => [$creating ? 'nullable' : 'sometimes', Rule::in(['draft', 'sent', 'approved', 'rejected', 'expired', 'cancelled'])],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ]);
    }

    private function authorizeProposal(Request $request, Proposal $proposal): void
    {
        abort_if(! $request->user()->hasRole('super_admin') && (int) $proposal->tenant_id !== (int) $request->user()->tenant_id, 403, 'Acesso não autorizado.');
        if ($request->user()->role === 'cliente') {
            abort_if(! Client::where('user_id', $request->user()->id)->whereKey($proposal->client_id)->exists(), 403, 'Acesso não autorizado.');
        }
    }

    private function notifyClient(Proposal $proposal, string $title, string $message): void
    {
        if ($proposal->client?->user_id) {
            $user = User::find($proposal->client->user_id);

            if ($user) {
                app(NotificationService::class)->notifyUser($user, $title, $message, 'info', 'proposals', $proposal);
            }
        }
    }

    private function activity(Request $request, Proposal $proposal, string $title): void
    {
        ClientActivity::create([
            'client_id' => $proposal->client_id,
            'user_id' => $request->user()?->id,
            'type' => 'proposal',
            'title' => $title,
            'description' => $proposal->title,
            'related_type' => 'proposal',
            'related_id' => $proposal->id,
            'created_at' => now(),
        ]);
    }
}
