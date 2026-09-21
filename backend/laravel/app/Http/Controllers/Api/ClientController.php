<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Client\ClientRequest;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\PlanLimitService;

class ClientController extends ApiController
{
    public function index(Request $request)
    {
        $query = Client::query()->with('user')->latest();

        if ($request->user()->role === 'cliente') {
            $query->where('user_id', $request->user()->id);
        }

        $query->when($request->filled('q'), function ($query) use ($request): void {
            $term = '%'.$request->string('q')->toString().'%';
            $query->where(fn ($query) => $query
                ->where('name', 'like', $term)
                ->orWhere('email', 'like', $term)
                ->orWhere('document', 'like', $term)
                ->orWhere('company_name', 'like', $term)
                ->orWhere('company_document', 'like', $term));
        });
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(ClientRequest $request, PlanLimitService $limits)
    {
        if ($request->user()->tenant_id) $limits->assertWithinLimit($request->user()->tenant_id, 'clients');
        $client = Client::create($request->validated());

        Log::info('Cliente criado.', ['client_id' => $client->id, 'user_id' => $request->user()->id]);
        $this->audit($request, 'create_client', 'clients', "Cliente {$client->id} criado.", null, $client->toArray(), Client::class, $client->id);

        return $this->created($client);
    }

    public function show(Request $request, Client $client)
    {
        $this->authorizeClient($request, $client);

        return $this->ok($client->load('user'));
    }

    public function overview360(Request $request, Client $client)
    {
        $this->authorizeClient($request, $client);
        $client->load([
            'contracts.responsible', 'contracts.statusHistories.user', 'contracts.renewals',
            'projects', 'recurringServices', 'tickets.assignee', 'serviceOrders.employee',
            'equipments', 'documents.uploader', 'activities.user', 'invoices.payments',
            'proposals.creator', 'quotes.items',
        ]);

        return $this->ok([
            'summary' => [
                'client' => $client->only(['id', 'name', 'email', 'document', 'company_name', 'status', 'origin']),
                'contracts' => $client->contracts->count(), 'projects' => $client->projects->count(),
                'tickets' => $client->tickets->count(), 'service_orders' => $client->serviceOrders->count(),
                'equipments' => $client->equipments->count(), 'invoices' => $client->invoices->count(),
                'documents' => $client->documents->count(), 'activities' => $client->activities->count(),
            ],
            'commercial' => ['quotes' => $client->quotes, 'proposals' => $client->proposals],
            'contracts' => $client->contracts, 'projects_services' => ['projects' => $client->projects, 'recurring_services' => $client->recurringServices],
            'support' => $client->tickets, 'service_orders' => $client->serviceOrders,
            'equipments' => $client->equipments, 'financial' => $client->invoices,
            'documents' => $client->documents, 'activities' => $client->activities,
        ]);
    }

    public function update(ClientRequest $request, Client $client)
    {
        $this->authorizeClient($request, $client);
        $client->update($request->validated());
        $this->audit($request, 'update_client', 'clients', "Cliente {$client->id} atualizado.", null, $client->fresh()->toArray(), Client::class, $client->id);

        return $this->ok($client, 'Cliente atualizado com sucesso.');
    }

    public function destroy(Request $request, Client $client)
    {
        $client->update(['status' => 'inactive']);
        $this->audit($request, 'delete_client', 'clients', "Cliente {$client->id} inativado.", null, $client->fresh()->toArray(), Client::class, $client->id, 'warning');

        return $this->ok($client, 'Cliente inativado com sucesso.');
    }

    private function authorizeClient(Request $request, Client $client): void
    {
        abort_if($request->user()->role === 'cliente' && $client->user_id !== $request->user()->id, 403, 'Acesso não autorizado.');
    }
}
