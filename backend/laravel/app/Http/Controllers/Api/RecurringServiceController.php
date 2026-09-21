<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\RecurringService\RecurringServiceRequest;
use App\Models\Client;
use App\Models\OperationalStatusHistory;
use App\Models\RecurringService;
use App\Services\StatusTransitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecurringServiceController extends ApiController
{
    public function index(Request $request)
    {
        $query = RecurringService::query()->with(['client', 'serviceProject'])->latest();

        if ($request->user()->role === 'cliente') {
            $query->whereIn('client_id', Client::where('user_id', $request->user()->id)->pluck('id'));
        }

        $query->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->integer('client_id')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(RecurringServiceRequest $request)
    {
        $data = $request->validated();
        $service = DB::transaction(function () use ($data, $request): RecurringService {
            $service = RecurringService::create([...$data, 'status' => $data['status'] ?? 'active']);
            $this->recordStatus($request, $service, null, $service->status);

            return $service;
        });

        $this->audit($request, 'create_recurring_service', 'financial', "Serviço recorrente {$service->id} criado.");

        return $this->created($service->load(['client', 'serviceProject']));
    }

    public function show(Request $request, RecurringService $recurringService)
    {
        $this->authorizeRecurringService($request, $recurringService);

        return $this->ok($recurringService->load(['client', 'serviceProject', 'invoices']));
    }

    public function update(RecurringServiceRequest $request, RecurringService $recurringService)
    {
        $data = $request->validated();
        DB::transaction(function () use ($recurringService, $data, $request): void {
            $locked = RecurringService::query()->lockForUpdate()->findOrFail($recurringService->id);
            $oldStatus = $locked->status;
            if (isset($data['status'])) {
                app(StatusTransitionService::class)->assert('recurring_service', $oldStatus, $data['status']);
            }
            $locked->update($data);
            if (isset($data['status']) && $data['status'] !== $oldStatus) {
                $this->recordStatus($request, $locked, $oldStatus, $data['status']);
            }
        });
        $this->audit($request, 'update_recurring_service', 'financial', "Serviço recorrente {$recurringService->id} atualizado.");

        return $this->ok($recurringService->load(['client', 'serviceProject']), 'Serviço recorrente atualizado.');
    }

    public function destroy(Request $request, RecurringService $recurringService)
    {
        abort_unless($request->user()->hasRole('admin', 'financeiro'), 403, 'Acesso não autorizado.');
        DB::transaction(function () use ($recurringService, $request): void {
            $locked = RecurringService::query()->lockForUpdate()->findOrFail($recurringService->id);
            app(StatusTransitionService::class)->assert('recurring_service', $locked->status, 'cancelled');
            $oldStatus = $locked->status;
            $locked->update(['status' => 'cancelled']);
            $this->recordStatus($request, $locked, $oldStatus, 'cancelled');
        });

        return $this->ok($recurringService, 'Serviço recorrente cancelado.');
    }

    private function authorizeRecurringService(Request $request, RecurringService $recurringService): void
    {
        if ($request->user()->role === 'cliente') {
            abort_if(! Client::where('user_id', $request->user()->id)->whereKey($recurringService->client_id)->exists(), 403, 'Acesso não autorizado.');
        }
    }

    private function recordStatus(Request $request, RecurringService $service, ?string $from, string $to): void
    {
        OperationalStatusHistory::create([
            'tenant_id' => $service->tenant_id,
            'entity_type' => 'recurring_service',
            'entity_id' => $service->id,
            'old_status' => $from,
            'new_status' => $to,
            'changed_by' => $request->user()->id,
        ]);
    }
}
