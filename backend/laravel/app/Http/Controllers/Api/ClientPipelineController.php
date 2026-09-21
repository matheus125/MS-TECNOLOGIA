<?php

namespace App\Http\Controllers\Api;

use App\Models\ClientPipeline;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Services\StatusTransitionService;
use App\Models\ClientPipelineHistory;
use Illuminate\Support\Facades\DB;

class ClientPipelineController extends ApiController
{
    public function index(Request $request)
    {
        $query = ClientPipeline::query()->with(['client', 'lead', 'responsible'])->latest();
        $query->when($request->filled('stage'), fn ($query) => $query->where('stage', $request->string('stage')));
        $query->when($request->filled('responsible_user_id'), fn ($query) => $query->where('responsible_user_id', $request->integer('responsible_user_id')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        abort_if(empty($data['client_id']) && empty($data['lead_id']), 422, 'Informe um cliente ou lead.');
        abort_if(($data['probability'] ?? 0) < 0 || ($data['probability'] ?? 0) > 100, 422, 'A probabilidade deve estar entre 0 e 100.');
        if (($data['stage'] ?? 'lead') === 'lost') abort_if(blank($data['loss_reason'] ?? null), 422, 'Informe o motivo da perda.');
        $pipeline = ClientPipeline::create($data);
        ClientPipelineHistory::create(['client_pipeline_id' => $pipeline->id, 'to_stage' => $pipeline->stage ?: 'lead', 'changed_by' => $request->user()->id]);

        return $this->created($pipeline->load(['client', 'responsible']));
    }

    public function show(ClientPipeline $clientPipeline)
    {
        abort_if(! request()->user()->hasRole('super_admin') && (int) $clientPipeline->tenant_id !== (int) request()->user()->tenant_id, 403, 'Acesso não autorizado.');
        return $this->ok($clientPipeline->load(['client', 'lead', 'responsible', 'histories.user']));
    }

    public function update(Request $request, ClientPipeline $clientPipeline)
    {
        abort_if(! $request->user()->hasRole('super_admin') && (int) $clientPipeline->tenant_id !== (int) $request->user()->tenant_id, 403, 'Acesso não autorizado.');
        $data = $this->validated($request, false);
        $old = $clientPipeline->toArray();
        DB::transaction(function () use ($clientPipeline, $data, $request): void {
            $locked = ClientPipeline::whereKey($clientPipeline->id)->lockForUpdate()->firstOrFail();
            if (isset($data['stage']) && $data['stage'] !== $locked->stage) {
                app(StatusTransitionService::class)->assert('pipeline', $locked->stage, $data['stage']);
                if ($data['stage'] === 'negotiation' && $locked->stage === 'lost') abort_unless($request->user()->hasRole('admin'), 403, 'Somente administrador pode reabrir oportunidade.');
                if ($data['stage'] === 'lost') abort_if(blank($data['loss_reason'] ?? null), 422, 'Informe o motivo da perda.');
                ClientPipelineHistory::create(['client_pipeline_id' => $locked->id, 'from_stage' => $locked->stage, 'to_stage' => $data['stage'], 'changed_by' => $request->user()->id, 'reason' => $data['loss_reason'] ?? $request->input('stage_reason')]);
            }
            $locked->update($data);
        });
        $clientPipeline->refresh();
        $this->audit($request, 'update_pipeline', 'commercial', 'Pipeline atualizado.', $old, $clientPipeline->fresh()->toArray(), 'client_pipeline', $clientPipeline->id);

        return $this->ok($clientPipeline->fresh()->load(['client', 'responsible']), 'Pipeline atualizado.');
    }

    private function validated(Request $request, bool $creating = true): array
    {
        $required = $creating ? 'required' : 'sometimes';

        return $request->validate([
            'client_id' => ['nullable', 'exists:clients,id'],
            'lead_id' => ['nullable', 'exists:leads,id'],
            'stage' => [$creating ? 'nullable' : 'sometimes', Rule::in(['lead', 'contacted', 'proposal_sent', 'negotiation', 'won', 'lost'])],
            'source' => ['nullable', 'string', 'max:120'],
            'estimated_value' => ['nullable', 'numeric', 'min:0'],
            'probability' => ['nullable', 'numeric', 'between:0,100'],
            'expected_close_date' => ['nullable', 'date'],
            'responsible_user_id' => ['nullable', 'exists:users,id'],
            'notes' => ['nullable', 'string'],
            'loss_reason' => ['nullable', 'string', 'max:2000'],
            'status' => ['nullable', Rule::in(['open', 'won', 'lost', 'cancelled'])],
        ]);
    }
}
