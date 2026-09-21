<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Contract\ContractRequest;
use App\Models\Client;
use App\Models\Contract;
use App\Models\DigitalAcceptance;
use App\Models\ContractStatusHistory;
use App\Models\ContractVersion;
use App\Services\NotificationService;
use App\Services\StatusTransitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ContractController extends ApiController
{
    public function index(Request $request)
    {
        $query = Contract::query()->with(['client', 'serviceProject', 'responsible'])->latest();

        if ($request->user()->role === 'cliente') {
            $query->whereIn('client_id', Client::where('user_id', $request->user()->id)->pluck('id'));
        }

        $query->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->integer('client_id')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('expires_until'), fn ($query) => $query->whereDate('end_date', '<=', $request->date('expires_until')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(ContractRequest $request)
    {
        $data = $request->validated();
        $data['file_path'] = $this->storeFile($request, $data['file_path'] ?? null);
        $data['contract_number'] = $data['contract_number'] ?? $this->nextNumber();
        $data['status'] = 'draft';
        $contract = Contract::create($data);
        ContractStatusHistory::create(['contract_id' => $contract->id, 'to_status' => 'draft', 'changed_by' => $request->user()->id]);

        $this->audit($request, 'create_contract', 'contracts', "Contrato {$contract->contract_number} criado.");
        $this->notifyAdminsWhenExpiring($contract);

        return $this->created($contract->load(['client', 'serviceProject']));
    }

    public function show(Request $request, Contract $contract)
    {
        $this->authorizeContract($request, $contract);

        return $this->ok($contract->load(['client', 'serviceProject', 'responsible', 'statusHistories.user', 'versions', 'renewals']));
    }

    public function update(ContractRequest $request, Contract $contract)
    {
        $this->authorizeContract($request, $contract);
        $data = $request->validated();
        $data['file_path'] = $this->storeFile($request, $data['file_path'] ?? $contract->file_path);
        $old = $contract->toArray();
        DB::transaction(function () use ($contract, $data, $request): void {
            $locked = Contract::whereKey($contract->id)->lockForUpdate()->firstOrFail();
            if (isset($data['status'])) app(StatusTransitionService::class)->assert('contract', $locked->status, $data['status']);
            if ($locked->status === 'active' || $locked->accepted_at) {
                ContractVersion::create(['contract_id' => $locked->id, 'version' => $locked->versions()->max('version') + 1, 'snapshot' => $locked->toArray(), 'changed_by' => $request->user()->id]);
            }
            $locked->update($data);
            if (isset($data['status']) && $data['status'] !== $locked->getOriginal('status')) {
                ContractStatusHistory::create(['contract_id' => $locked->id, 'from_status' => $locked->getOriginal('status'), 'to_status' => $data['status'], 'changed_by' => $request->user()->id]);
            }
        });
        $contract->refresh();

        $this->audit($request, 'update_contract', 'contracts', "Contrato {$contract->id} atualizado.", $old, $contract->toArray(), 'contract', $contract->id);
        $this->notifyAdminsWhenExpiring($contract);

        return $this->ok($contract->load(['client', 'serviceProject']), 'Contrato atualizado com sucesso.');
    }

    public function destroy(Request $request, Contract $contract)
    {
        $this->authorizeContract($request, $contract);
        abort_unless($request->user()->hasRole('super_admin', 'admin', 'financeiro'), 403, 'Acesso não autorizado.');
        $reason = $request->input('cancellation_reason');
        abort_if(blank($reason), 422, 'Informe o motivo do cancelamento.');
        DB::transaction(function () use ($contract, $request, $reason): void {
            $locked = Contract::whereKey($contract->id)->lockForUpdate()->firstOrFail();
            app(StatusTransitionService::class)->assert('contract', $locked->status, 'cancelled');
            $old = $locked->status;
            $locked->update(['status' => 'cancelled', 'cancellation_reason' => $reason, 'cancelled_at' => now()]);
            ContractStatusHistory::create(['contract_id' => $locked->id, 'from_status' => $old, 'to_status' => 'cancelled', 'changed_by' => $request->user()->id, 'reason' => $reason]);
        });
        $contract->refresh();
        $this->audit($request, 'cancel_contract', 'contracts', "Contrato {$contract->id} cancelado.");

        return $this->ok($contract, 'Contrato cancelado com sucesso.');
    }

    public function renew(Request $request, Contract $contract)
    {
        $this->authorizeContract($request, $contract);
        abort_unless($request->user()->hasRole('super_admin', 'admin', 'financeiro', 'customer_success'), 403, 'Acesso não autorizado.');

        $data = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'value' => ['nullable', 'numeric', 'min:0'],
        ]);

        $renewed = DB::transaction(function () use ($contract, $data, $request): Contract {
            $locked = Contract::whereKey($contract->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($locked->status, ['active', 'expired'], true), 422, 'Somente contratos ativos ou expirados podem ser renovados.');
            $renewed = Contract::create([
                'client_id' => $locked->client_id, 'service_project_id' => $locked->service_project_id,
                'title' => $locked->title, 'contract_type' => $locked->contract_type,
                'contract_number' => $this->nextNumber(), 'start_date' => $data['start_date'], 'end_date' => $data['end_date'],
                'value' => $data['value'] ?? $locked->value, 'periodicity' => $locked->periodicity, 'conditions' => $locked->conditions,
                'responsible_user_id' => $locked->responsible_user_id, 'renewed_from_id' => $locked->id, 'status' => 'draft',
                'renewal_type' => $locked->renewal_type, 'auto_renew' => $locked->auto_renew,
            ]);
            ContractStatusHistory::create(['contract_id' => $renewed->id, 'to_status' => 'draft', 'changed_by' => $request->user()->id, 'reason' => 'Renovação do contrato '.$locked->id]);
            return $renewed;
        });

        $this->audit($request, 'renew_contract', 'contracts', "Contrato {$contract->id} renovado.");

        return $this->created($renewed->load(['client', 'serviceProject']), 'Novo ciclo contratual criado.');
    }

    public function send(Request $request, Contract $contract)
    {
        $this->authorizeContract($request, $contract);
        abort_unless($request->user()->hasRole('super_admin', 'admin', 'financeiro', 'customer_success'), 403, 'Acesso não autorizado.');
        DB::transaction(function () use ($contract, $request): void {
            $locked = Contract::whereKey($contract->id)->lockForUpdate()->firstOrFail();
            app(StatusTransitionService::class)->assert('contract', $locked->status, 'awaiting_acceptance');
            $locked->update(['status' => 'awaiting_acceptance']);
            ContractStatusHistory::create(['contract_id' => $locked->id, 'from_status' => 'draft', 'to_status' => 'awaiting_acceptance', 'changed_by' => $request->user()->id]);
        });
        $contract->refresh();
        $this->audit($request, 'send_contract', 'contracts', "Contrato {$contract->id} enviado para aceite.", null, $contract->toArray(), 'contract', $contract->id);
        return $this->ok($contract, 'Contrato enviado para aceite.');
    }

    public function accept(Request $request, Contract $contract)
    {
        $this->authorizeContract($request, $contract);
        $existing = DigitalAcceptance::where('related_type', 'contract')->where('related_id', $contract->id)->first();
        if ($existing) return $this->ok($existing, 'Contrato já aceito.');
        $acceptance = DB::transaction(function () use ($contract, $request): DigitalAcceptance {
            $locked = Contract::whereKey($contract->id)->lockForUpdate()->firstOrFail();
            app(StatusTransitionService::class)->assert('contract', $locked->status, 'active');
            $locked->update(['status' => 'active', 'accepted_at' => now()]);
            ContractStatusHistory::create(['contract_id' => $locked->id, 'from_status' => 'awaiting_acceptance', 'to_status' => 'active', 'changed_by' => $request->user()->id]);
            return DigitalAcceptance::firstOrCreate(
            ['related_type' => 'contract', 'related_id' => $locked->id, 'version' => 1, 'accepted_email' => $request->input('accepted_email', $request->user()->email)],
            [
                'user_id' => $request->user()->id,
                'client_id' => $contract->client_id,
                'accepted_name' => $request->input('accepted_name', $request->user()->name),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'accepted_at' => now(),
                'source' => 'portal',
            ]
            );
        });

        return $this->ok($acceptance, 'Contrato aceito digitalmente.');
    }

    private function storeFile(Request $request, ?string $fallback): ?string
    {
        return $request->hasFile('file')
            ? $request->file('file')->store('contracts', 'local')
            : $fallback;
    }

    private function nextNumber(): string
    {
        $year = now()->year;
        $last = Contract::withoutGlobalScopes()->where('contract_number', 'like', "CTR-{$year}-%")->orderByDesc('contract_number')->value('contract_number');
        $sequence = $last ? ((int) substr($last, -4)) + 1 : 1;
        return sprintf('CTR-%d-%04d', $year, $sequence);
    }

    private function notifyAdminsWhenExpiring(Contract $contract): void
    {
        if (! $contract->end_date || ! in_array($contract->status, ['active', 'draft'], true)) {
            return;
        }

        if ($contract->end_date->isPast() || $contract->end_date->greaterThan(now()->addDays(30))) {
            return;
        }

        app(NotificationService::class)->notifyRoles(
            ['admin', 'financeiro'],
            'Contrato próximo do vencimento',
            "O contrato {$contract->contract_number} vence em {$contract->end_date->format('d/m/Y')}.",
            'contract',
            'contracts',
            $contract,
            $contract->client?->user?->tenant_id,
        );
    }

    private function authorizeContract(Request $request, Contract $contract): void
    {
        abort_if(! $request->user()->hasRole('super_admin') && (int) $contract->tenant_id !== (int) $request->user()->tenant_id, 403, 'Acesso não autorizado.');
        if ($request->user()->role === 'cliente') {
            abort_if(! Client::where('user_id', $request->user()->id)->whereKey($contract->client_id)->exists(), 403, 'Acesso não autorizado.');
        }
    }
}
