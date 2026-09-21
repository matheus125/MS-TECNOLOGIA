<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Lead\LeadRequest;
use App\Models\Client;
use App\Models\Lead;
use App\Models\Proposal;
use App\Models\LeadStatusHistory;
use App\Services\StatusTransitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeadController extends ApiController
{
    public function index(Request $request)
    {
        $query = Lead::query()->with(['assignee', 'convertedClient'])->latest();
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('source'), fn ($query) => $query->where('source', $request->string('source')));
        $query->when($request->filled('assigned_to'), fn ($query) => $query->where('assigned_to', $request->integer('assigned_to')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(LeadRequest $request)
    {
        abort_if(Lead::where('email', $request->validated('email'))->whereIn('status', ['new', 'contacted', 'qualified', 'proposal_sent'])->exists(), 422, 'Já existe um lead ativo com este e-mail.');
        $data = $request->validated();
        $lead = Lead::create($data);
        LeadStatusHistory::create(['lead_id' => $lead->id, 'to_status' => $lead->status ?: 'new', 'changed_by' => $request->user()->id]);
        $this->audit($request, 'create_lead', 'commercial', "Lead {$lead->id} criado.");

        return $this->created($lead);
    }

    public function show(Lead $lead)
    {
        abort_if(! request()->user()->hasRole('super_admin') && (int) $lead->tenant_id !== (int) request()->user()->tenant_id, 403, 'Acesso não autorizado.');
        return $this->ok($lead->load(['assignee', 'convertedClient', 'quotes', 'statusHistories.user']));
    }

    public function update(LeadRequest $request, Lead $lead)
    {
        abort_if(! $request->user()->hasRole('super_admin') && (int) $lead->tenant_id !== (int) $request->user()->tenant_id, 403, 'Acesso não autorizado.');
        $data = $request->validated();
        if (isset($data['status'])) {
            app(StatusTransitionService::class)->assert('lead', $lead->status, $data['status']);
            if (in_array($data['status'], ['lost', 'cancelled'], true)) {
                abort_if(blank($data['loss_reason'] ?? null), 422, 'Informe o motivo da perda ou cancelamento.');
            }
        }
        $old = $lead->toArray();
        DB::transaction(function () use ($lead, $data, $request): void {
            $locked = Lead::whereKey($lead->id)->lockForUpdate()->firstOrFail();
            if (isset($data['status']) && $data['status'] !== $locked->status) {
                app(StatusTransitionService::class)->assert('lead', $locked->status, $data['status']);
                LeadStatusHistory::create(['lead_id' => $locked->id, 'from_status' => $locked->status, 'to_status' => $data['status'], 'changed_by' => $request->user()->id, 'reason' => $data['loss_reason'] ?? null]);
            }
            $locked->update($data);
        });
        $lead->refresh();
        $this->audit($request, 'update_lead', 'commercial', "Lead {$lead->id} atualizado.", $old, $lead->toArray(), 'lead', $lead->id);

        return $this->ok($lead, 'Lead atualizado.');
    }

    public function convertClient(Request $request, Lead $lead)
    {
        abort_unless($request->user()->hasRole('admin', 'comercial'), 403, 'Acesso não autorizado.');
        abort_if(! $request->user()->hasRole('super_admin') && (int) $lead->tenant_id !== (int) $request->user()->tenant_id, 403, 'Acesso não autorizado.');
        $result = DB::transaction(function () use ($lead, $request) {
            $lead = Lead::whereKey($lead->id)->lockForUpdate()->firstOrFail();
            if ($lead->converted_client_id) return [Client::findOrFail($lead->converted_client_id), true, $lead];
            $client = Client::where(function ($query) use ($lead) {
                $query->where('email', $lead->email)->orWhere(function ($query) use ($lead) {
                    $query->whereNotNull('document')->where('document', $lead->document);
                });
            })->first();
            $client ??= Client::create([
                'name' => $lead->name, 'email' => $lead->email, 'phone' => $lead->phone,
                'company_name' => $lead->company_name, 'document' => $lead->document,
                'status' => 'active', 'origin' => 'lead',
            ]);
            $oldStatus = $lead->status;
            $lead->update(['status' => 'converted', 'converted_client_id' => $client->id]);
            LeadStatusHistory::create(['lead_id' => $lead->id, 'from_status' => $oldStatus, 'to_status' => 'converted', 'changed_by' => $request->user()->id]);
            return [$client, false, $lead];
        });
        [$client, $alreadyConverted, $lead] = $result;
        if ($alreadyConverted) return $this->ok($client, 'Lead já convertido.');
        $this->audit($request, 'convert_lead_client', 'commercial', "Lead {$lead->id} convertido no cliente {$client->id}.");
        return $this->created($client, 'Lead convertido em cliente.');
    }

    public function createProposal(Request $request, Lead $lead)
    {
        abort_unless($request->user()->hasRole('admin'), 403, 'Acesso não autorizado.');
        $clientId = $lead->converted_client_id ?? $request->integer('client_id');
        abort_unless($clientId, 422, 'Converta o lead em cliente ou informe um cliente.');

        $proposal = Proposal::create([
            'client_id' => $clientId,
            'title' => $request->input('title', $lead->interest ?: 'Proposta comercial'),
            'description' => $request->input('description', $lead->message),
            'proposal_number' => 'PROP-'.now()->format('YmdHis'),
            'value' => $request->input('value', 0),
            'status' => 'draft',
            'created_by' => $request->user()->id,
        ]);
        $lead->update(['status' => 'proposal_sent']);

        return $this->created($proposal, 'Proposta criada a partir do lead.');
    }
}
