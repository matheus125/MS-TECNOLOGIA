<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ServiceOrder\ServiceOrderRequest;
use App\Models\Client;
use App\Models\DigitalAcceptance;
use App\Models\Employee;
use App\Models\EquipmentMaintenanceHistory;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderItem;
use App\Models\OperationalStatusHistory;
use App\Models\ServiceProject;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Models\SupportTicket;
use App\Services\NotificationService;
use App\Services\StatusTransitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\StockBalanceService;

class ServiceOrderController extends ApiController
{
    public function index(Request $request)
    {
        $query = ServiceOrder::query()->with(['client', 'ticket', 'employee', 'equipment'])->latest();
        $this->scopeByRole($request, $query);

        $query->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->integer('client_id')));
        $query->when($request->filled('employee_id'), fn ($query) => $query->where('employee_id', $request->integer('employee_id')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('service_type'), fn ($query) => $query->where('service_type', $request->string('service_type')));
        $query->when($request->filled('date_from'), fn ($query) => $query->whereDate('scheduled_at', '>=', $request->date('date_from')));
        $query->when($request->filled('date_to'), fn ($query) => $query->whereDate('scheduled_at', '<=', $request->date('date_to')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(ServiceOrderRequest $request)
    {
        $data = $request->validated();
        abort_if(isset($data['status']) && ! in_array($data['status'], ['open', 'scheduled'], true), 422, 'Uma OS deve iniciar aberta ou agendada.');
        $ticket = isset($data['ticket_id']) ? SupportTicket::find($data['ticket_id']) : null;

        $clientId = $data['client_id'] ?? $ticket?->client_id;
        if (! empty($data['service_project_id'])) {
            $project = ServiceProject::findOrFail($data['service_project_id']);
            abort_if((int) $project->client_id !== (int) $clientId, 422, 'O projeto não pertence ao cliente informado.');
        }

        $order = DB::transaction(function () use ($data, $clientId, $ticket, $request): ServiceOrder {
            $order = ServiceOrder::create([
                ...$data,
                'client_id' => $clientId,
                'employee_id' => $data['employee_id'] ?? null,
                'equipment_id' => $data['equipment_id'] ?? $ticket?->equipment_id,
                'number' => $data['number'] ?? $this->nextNumber(),
                'status' => $data['status'] ?? 'open',
                'created_by' => $request->user()->id,
            ]);
            $this->recordStatus($request, $order, null, $order->status);

            return $order;
        });

        $this->notifyPeople($order);
        $this->audit($request, 'create_service_order', 'service_orders', "OS {$order->number} criada.");

        return $this->created($order->load(['client', 'ticket', 'employee', 'equipment']));
    }

    public function show(Request $request, ServiceOrder $serviceOrder)
    {
        abort_unless($this->canView($request, $serviceOrder), 403, 'Acesso não autorizado.');

        return $this->ok($serviceOrder->load(['client', 'ticket', 'employee', 'equipment.maintenanceHistories', 'items.stockItem']));
    }

    public function update(ServiceOrderRequest $request, ServiceOrder $serviceOrder)
    {
        abort_unless($this->canOperate($request, $serviceOrder), 403, 'Acesso não autorizado.');
        $data = $request->validated();
        $oldStatus = $serviceOrder->status;

        DB::transaction(function () use ($serviceOrder, $data, $request, $oldStatus): void {
            $locked = ServiceOrder::query()->lockForUpdate()->findOrFail($serviceOrder->id);
            if (isset($data['status'])) {
                app(StatusTransitionService::class)->assert('service_order', $locked->status, $data['status']);
            }
            $locked->update($data);
            if (isset($data['status']) && $data['status'] !== $oldStatus) {
                $this->recordStatus($request, $locked, $oldStatus, $data['status']);
            }
        });
        $this->audit($request, 'update_service_order', 'service_orders', "OS {$serviceOrder->number} atualizada.");

        return $this->ok($serviceOrder->load(['client', 'employee', 'equipment']), 'Ordem de serviço atualizada.');
    }

    public function start(Request $request, ServiceOrder $serviceOrder)
    {
        abort_unless($this->canOperate($request, $serviceOrder), 403, 'Acesso não autorizado.');
        if ($serviceOrder->status === 'in_progress') {
            return $this->ok($serviceOrder, 'Atendimento já iniciado.');
        }

        DB::transaction(function () use ($serviceOrder, $request): void {
            $locked = ServiceOrder::query()->lockForUpdate()->findOrFail($serviceOrder->id);
            $oldStatus = $locked->status;
            app(StatusTransitionService::class)->assert('service_order', $locked->status, 'in_progress');
            $locked->update(['status' => 'in_progress', 'started_at' => $locked->started_at ?: now()]);
            $this->recordStatus($request, $locked, $oldStatus, 'in_progress');
        });
        $this->audit($request, 'start_service_order', 'service_orders', "OS {$serviceOrder->number} iniciada.");

        return $this->ok($serviceOrder, 'Atendimento iniciado.');
    }

    public function finish(Request $request, ServiceOrder $serviceOrder)
    {
        abort_unless($this->canOperate($request, $serviceOrder), 403, 'Acesso não autorizado.');

        $data = $request->validate([
            'technical_report' => ['required', 'string', 'min:10'],
            'diagnosis' => ['nullable', 'string'],
            'execution_description' => ['nullable', 'string'],
            'maintenance_type' => ['nullable', 'in:preventive,corrective,installation,replacement,inspection'],
        ]);

        DB::transaction(function () use ($serviceOrder, $data, $request): void {
            $locked = ServiceOrder::query()->lockForUpdate()->findOrFail($serviceOrder->id);
            abort_unless($locked->status === 'in_progress', 422, 'Somente uma OS em execução pode ser finalizada.');
            abort_if($locked->started_at === null, 422, 'A OS precisa ser iniciada antes da finalização.');
            $locked->update([
                'status' => 'completed',
                'finished_at' => now(),
                'technical_report' => $data['technical_report'] ?? $serviceOrder->technical_report,
                'diagnosis' => $data['diagnosis'] ?? $serviceOrder->diagnosis,
                'execution_description' => $data['execution_description'] ?? $serviceOrder->execution_description,
            ]);
            $this->recordStatus($request, $locked, 'in_progress', 'completed');

            if ($serviceOrder->equipment_id && ($data['technical_report'] ?? null)) {
                EquipmentMaintenanceHistory::create([
                    'equipment_id' => $serviceOrder->equipment_id,
                    'service_order_id' => $serviceOrder->id,
                    'ticket_id' => $serviceOrder->ticket_id,
                    'performed_by' => $request->user()->id,
                    'description' => $data['technical_report'],
                    'maintenance_type' => $data['maintenance_type'] ?? 'corrective',
                    'performed_at' => now(),
                ]);
            }
        });

        $this->audit($request, 'finish_service_order', 'service_orders', "OS {$serviceOrder->number} finalizada.");
        $this->notifyServiceOrderFinished($serviceOrder->fresh(['client.user', 'employee.user']));

        return $this->ok($serviceOrder->fresh(['equipment.maintenanceHistories']), 'Atendimento finalizado.');
    }

    public function accept(Request $request, ServiceOrder $serviceOrder)
    {
        abort_unless($this->canView($request, $serviceOrder), 403, 'Acesso não autorizado.');
        $data = $request->validate([
            'accepted_name' => ['nullable', 'string', 'max:255'],
            'accepted_email' => ['nullable', 'email', 'max:255'],
            'source' => ['nullable', 'string', 'max:40'],
        ]);

        $acceptance = DB::transaction(function () use ($serviceOrder, $request, $data): DigitalAcceptance {
            $locked = ServiceOrder::query()->lockForUpdate()->findOrFail($serviceOrder->id);
            abort_if(! in_array($locked->status, ['completed', 'accepted'], true), 422, 'A OS precisa estar concluída para aceite.');
            $email = $data['accepted_email'] ?? $request->user()->email;
            $name = $data['accepted_name'] ?? $request->user()->name;
            $acceptance = DigitalAcceptance::firstOrCreate(
                ['related_type' => 'service_order', 'related_id' => $locked->id, 'accepted_email' => $email],
                [
                    'tenant_id' => $locked->tenant_id,
                    'user_id' => $request->user()->id,
                    'client_id' => $locked->client_id,
                    'version' => 1,
                    'source' => $data['source'] ?? 'portal',
                    'accepted_name' => $name,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'accepted_at' => now(),
                ],
            );

            if ($locked->status === 'completed') {
                app(StatusTransitionService::class)->assert('service_order', 'completed', 'accepted');
                $locked->update(['status' => 'accepted', 'accepted_at' => $acceptance->accepted_at, 'accepted_by' => $request->user()->id]);
                $this->recordStatus($request, $locked, 'completed', 'accepted');
            }

            return $acceptance;
        });

        $this->audit($request, 'accept_service_order', 'service_orders', "Aceite da OS {$serviceOrder->number} registrado.");

        return $this->ok($acceptance, 'Aceite registrado.');
    }

    public function addItem(Request $request, ServiceOrder $serviceOrder)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte', 'funcionario'), 403, 'Acesso não autorizado.');
        abort_unless($this->canOperate($request, $serviceOrder), 403, 'Acesso não autorizado.');

        $data = $request->validate([
            'stock_item_id' => ['required', 'exists:stock_items,id'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'unit_value' => ['nullable', 'numeric', 'min:0'],
        ]);

        $item = DB::transaction(function () use ($data, $request, $serviceOrder) {
            $stockItem = StockItem::lockForUpdate()->findOrFail($data['stock_item_id']);
            $quantity = (float) $data['quantity'];
            abort_if(ServiceOrderItem::where('service_order_id', $serviceOrder->id)->where('stock_item_id', $stockItem->id)->exists(), 422, 'Este material já foi adicionado à OS.');
            abort_if((float) $stockItem->quantity < $quantity, 422, 'Estoque insuficiente para este material.');

            $orderItem = ServiceOrderItem::create([
                'service_order_id' => $serviceOrder->id,
                'stock_item_id' => $stockItem->id,
                'quantity' => $quantity,
                'unit_value' => $data['unit_value'] ?? 0,
                'total_value' => $quantity * (float) ($data['unit_value'] ?? 0),
            ]);

            StockMovement::create([
                'stock_item_id' => $stockItem->id,
                'tenant_id' => $stockItem->tenant_id,
                'type' => 'OS_CONSUMPTION',
                'quantity' => $quantity,
                'reason' => "Material usado na OS {$serviceOrder->number}",
                'related_type' => ServiceOrder::class,
                'related_id' => $serviceOrder->id,
                'created_by' => $request->user()->id,
            ]);
            app(StockBalanceService::class)->synchronize($stockItem);

            return $orderItem;
        });

        $this->audit($request, 'add_service_order_item', 'service_orders', "Material adicionado na OS {$serviceOrder->number}.");

        return $this->created($item->load('stockItem'), 'Material adicionado à OS.');
    }

    private function scopeByRole(Request $request, $query): void
    {
        if ($request->user()->role === 'cliente') {
            $query->whereIn('client_id', Client::where('user_id', $request->user()->id)->pluck('id'));
        }

        if ($request->user()->role === 'funcionario') {
            $query->whereIn('employee_id', Employee::where('user_id', $request->user()->id)->pluck('id'));
        }
    }

    private function canView(Request $request, ServiceOrder $serviceOrder): bool
    {
        if ($request->user()->hasRole('super_admin', 'admin', 'suporte', 'financeiro')) {
            return true;
        }

        if ($request->user()->role === 'cliente') {
            return Client::where('user_id', $request->user()->id)->whereKey($serviceOrder->client_id)->exists();
        }

        return Employee::where('user_id', $request->user()->id)->whereKey($serviceOrder->employee_id)->exists();
    }

    private function canOperate(Request $request, ServiceOrder $serviceOrder): bool
    {
        return $request->user()->hasRole('super_admin', 'admin', 'suporte')
            || Employee::where('user_id', $request->user()->id)->whereKey($serviceOrder->employee_id)->exists();
    }

    private function nextNumber(): string
    {
        return 'OS-'.now()->format('YmdHis').'-'.str_pad((string) random_int(1, 999), 3, '0', STR_PAD_LEFT);
    }

    private function recordStatus(Request $request, ServiceOrder $order, ?string $from, string $to): void
    {
        OperationalStatusHistory::create([
            'tenant_id' => $order->tenant_id,
            'entity_type' => 'service_order',
            'entity_id' => $order->id,
            'old_status' => $from,
            'new_status' => $to,
            'changed_by' => $request->user()->id,
        ]);
    }

    private function notifyPeople(ServiceOrder $order): void
    {
        $order->loadMissing(['client.user', 'employee.user']);

        foreach ([$order->client?->user, $order->employee?->user] as $user) {
            if ($user) {
                app(NotificationService::class)->notifyUser(
                    $user,
                    'Ordem de serviço criada',
                    "OS {$order->number} criada: {$order->title}.",
                    'support',
                    'service_orders',
                    $order,
                );
            }
        }
    }

    private function notifyServiceOrderFinished(ServiceOrder $order): void
    {
        foreach ([$order->client?->user, $order->employee?->user] as $user) {
            if ($user) {
                app(NotificationService::class)->notifyUser(
                    $user,
                    'Ordem de serviço finalizada',
                    "OS {$order->number} foi finalizada.",
                    'success',
                    'service_orders',
                    $order,
                );
            }
        }
    }
}
