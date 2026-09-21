<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ClientEquipment\ClientEquipmentRequest;
use App\Models\Client;
use App\Models\ClientEquipment;
use Illuminate\Http\Request;

class ClientEquipmentController extends ApiController
{
    public function index(Request $request)
    {
        $query = ClientEquipment::query()->with('client')->latest();

        if ($request->user()->role === 'cliente') {
            $query->whereIn('client_id', Client::where('user_id', $request->user()->id)->pluck('id'));
        }

        $query->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->integer('client_id')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('q'), function ($query) use ($request): void {
            $q = '%'.$request->string('q').'%';
            $query->where(fn ($query) => $query->where('name', 'like', $q)
                ->orWhere('brand', 'like', $q)
                ->orWhere('model', 'like', $q)
                ->orWhere('serial_number', 'like', $q)
                ->orWhere('patrimony_number', 'like', $q));
        });
        $query->when($request->boolean('warranty_expiring'), fn ($query) => $query->whereBetween('warranty_until', [now(), now()->addDays(30)]));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(ClientEquipmentRequest $request)
    {
        $data = $request->validated();
        if ($request->user()->role === 'cliente') {
            $data['client_id'] = Client::where('user_id', $request->user()->id)->value('id');
            abort_unless($data['client_id'], 403, 'Cliente não vinculado.');
        }
        $equipment = ClientEquipment::create($data);
        $this->audit($request, 'create_client_equipment', 'equipments', "Equipamento {$equipment->name} criado.");

        return $this->created($equipment->load('client'));
    }

    public function show(Request $request, ClientEquipment $clientEquipment)
    {
        abort_unless($this->canView($request, $clientEquipment), 403, 'Acesso não autorizado.');

        return $this->ok($clientEquipment->load(['client', 'maintenanceHistories.serviceOrder']));
    }

    public function update(ClientEquipmentRequest $request, ClientEquipment $clientEquipment)
    {
        abort_unless($this->canView($request, $clientEquipment) && ! $request->user()->hasRole('cliente'), 403, 'Acesso não autorizado.');
        $clientEquipment->update($request->validated());
        $this->audit($request, 'update_client_equipment', 'equipments', "Equipamento {$clientEquipment->id} atualizado.");

        return $this->ok($clientEquipment->load('client'), 'Equipamento atualizado.');
    }

    public function destroy(Request $request, ClientEquipment $clientEquipment)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte'), 403, 'Acesso não autorizado.');
        $clientEquipment->update(['status' => 'inactive']);

        return $this->ok($clientEquipment, 'Equipamento inativado.');
    }

    private function canView(Request $request, ClientEquipment $equipment): bool
    {
        if ($request->user()->hasRole('admin', 'suporte')) {
            return true;
        }

        return $request->user()->role === 'cliente'
            && Client::where('user_id', $request->user()->id)->whereKey($equipment->client_id)->exists();
    }
}
