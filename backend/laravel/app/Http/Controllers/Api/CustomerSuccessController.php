<?php

namespace App\Http\Controllers\Api;

use App\Models\Client;
use App\Models\ClientPipeline;
use App\Models\CustomerSuccessAccount;
use App\Models\CustomerSuccessAction;
use App\Services\CustomerSuccessMetricsService;
use Illuminate\Http\Request;

class CustomerSuccessController extends ApiController
{
    public function dashboard(CustomerSuccessMetricsService $metrics) { return $this->ok($metrics->dashboard()); }

    public function index(Request $request)
    {
        $query = CustomerSuccessAccount::with(['client', 'owner'])->latest();
        if ($request->user()->role === 'customer_success') $query->where(fn ($q) => $q->where('owner_user_id', $request->user()->id)->orWhereNull('owner_user_id'));
        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['client_id' => ['required', 'integer', 'exists:clients,id'], 'owner_user_id' => ['nullable', 'integer', 'exists:users,id'], 'status' => ['nullable', 'in:onboarding,active,at_risk,renewal,closed'], 'health_mode' => ['nullable', 'in:manual,automated'], 'manual_health' => ['nullable', 'in:healthy,attention,risk'], 'notes' => ['nullable', 'string'], 'last_contact_at' => ['nullable', 'date']]);
        $client = Client::findOrFail($data['client_id']);
        abort_if((int) $client->tenant_id !== (int) $request->user()->tenant_id && ! $request->user()->hasRole('super_admin'), 403, 'Acesso não autorizado.');
        $account = CustomerSuccessAccount::updateOrCreate(['client_id' => $client->id], $data + ['tenant_id' => $client->tenant_id]);
        $this->audit($request, 'create_customer_success_account', 'customer_success', 'Conta de Customer Success criada.', null, $account->toArray(), 'customer_success_account', $account->id);
        return $this->created($account->load(['client', 'owner']));
    }

    public function show(Request $request, CustomerSuccessAccount $account, CustomerSuccessMetricsService $metrics)
    {
        $this->authorizeAccount($request, $account);
        return $this->ok($metrics->account($account));
    }

    public function update(Request $request, CustomerSuccessAccount $account)
    {
        $this->authorizeAccount($request, $account);
        $data = $request->validate(['owner_user_id' => ['nullable', 'integer', 'exists:users,id'], 'status' => ['nullable', 'in:onboarding,active,at_risk,renewal,closed'], 'health_mode' => ['nullable', 'in:manual,automated'], 'manual_health' => ['nullable', 'in:healthy,attention,risk'], 'health_score' => ['nullable', 'integer', 'between:0,100'], 'notes' => ['nullable', 'string'], 'last_contact_at' => ['nullable', 'date']]);
        $old = $account->toArray(); $account->update($data);
        $this->audit($request, 'update_customer_success_account', 'customer_success', 'Conta CS atualizada.', $old, $account->fresh()->toArray(), 'customer_success_account', $account->id);
        return $this->ok($account->fresh()->load(['client', 'owner']));
    }

    public function action(Request $request, CustomerSuccessAccount $account)
    {
        $this->authorizeAccount($request, $account);
        $data = $request->validate(['type' => ['required', 'string', 'max:80'], 'description' => ['required', 'string'], 'status' => ['nullable', 'in:planned,in_progress,completed,cancelled'], 'performed_at' => ['nullable', 'date'], 'metadata' => ['nullable', 'array']]);
        $action = CustomerSuccessAction::create($data + ['tenant_id' => $account->tenant_id, 'customer_success_account_id' => $account->id, 'user_id' => $request->user()->id, 'performed_at' => $data['performed_at'] ?? now()]);
        $account->update(['last_contact_at' => $action->performed_at]);
        $this->audit($request, 'create_customer_success_action', 'customer_success', 'Ação CS registrada.', null, $action->toArray(), 'customer_success_action', $action->id);
        return $this->created($action->load('user'));
    }

    public function expansionOpportunity(Request $request, CustomerSuccessAccount $account)
    {
        $this->authorizeAccount($request, $account);
        $data = $request->validate(['estimated_value' => ['nullable', 'numeric', 'min:0'], 'probability' => ['nullable', 'numeric', 'between:0,100'], 'notes' => ['nullable', 'string'], 'expected_close_date' => ['nullable', 'date']]);
        $opportunity = ClientPipeline::create($data + ['tenant_id' => $account->tenant_id, 'client_id' => $account->client_id, 'stage' => 'lead', 'source' => 'customer_success', 'status' => 'open', 'responsible_user_id' => $request->user()->id]);
        $this->audit($request, 'create_expansion_opportunity', 'customer_success', 'Oportunidade de expansão criada; nenhuma venda foi registrada.', null, $opportunity->toArray(), 'client_pipeline', $opportunity->id);
        return $this->created($opportunity->load(['client', 'responsible']), 'Oportunidade de expansão criada.');
    }

    private function authorizeAccount(Request $request, CustomerSuccessAccount $account): void
    {
        abort_if(! $request->user()->hasRole('super_admin') && (int) $account->tenant_id !== (int) $request->user()->tenant_id, 403, 'Acesso não autorizado.');
        if ($request->user()->role === 'customer_success') abort_if($account->owner_user_id && (int) $account->owner_user_id !== (int) $request->user()->id, 403, 'Acesso não autorizado.');
    }
}
