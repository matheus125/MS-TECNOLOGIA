<?php

namespace App\Http\Controllers\Api;

use App\Models\Appointment;
use App\Models\ClientEquipment;
use App\Models\ServiceOrder;
use App\Models\StockItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OperationalReportController extends ApiController
{
    public function serviceOrders(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte', 'financeiro'), 403, 'Acesso não autorizado.');
        $rows = ServiceOrder::query()
            ->with(['client', 'employee'])
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('created_at', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('created_at', '<=', $request->date('date_to')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest()
            ->get();

        return $this->respond($request, 'service-orders.csv', $rows->map(fn ($row) => [
            'number' => $row->number,
            'client' => $row->client?->name,
            'employee' => $row->employee?->name,
            'status' => $row->status,
            'scheduled_at' => $row->scheduled_at?->toDateTimeString(),
        ])->all());
    }

    public function equipments(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte'), 403, 'Acesso não autorizado.');
        $rows = ClientEquipment::query()
            ->with('client')
            ->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->integer('client_id')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest()
            ->get()
            ->map(fn ($row) => [
                'name' => $row->name,
                'client' => $row->client?->name,
                'brand' => $row->brand,
                'model' => $row->model,
                'serial_number' => $row->serial_number,
                'status' => $row->status,
                'warranty_until' => $row->warranty_until?->toDateString(),
            ])->all();

        return $this->respond($request, 'equipments.csv', $rows);
    }

    public function stock(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte'), 403, 'Acesso não autorizado.');
        $items = StockItem::query()
            ->when($request->boolean('minimum'), fn ($query) => $query->whereColumn('quantity', '<=', 'minimum_quantity'))
            ->get()
            ->map(fn ($row) => [
                'name' => $row->name,
                'sku' => $row->sku,
                'category' => $row->category,
                'quantity' => $row->quantity,
                'minimum_quantity' => $row->minimum_quantity,
                'status' => $row->status,
            ])->all();

        $movements = StockMovement::query()->latest()->limit(50)->get();

        return $request->query('export') === 'csv'
            ? $this->csv('stock.csv', $items)
            : $this->ok(['items' => $items, 'recent_movements' => $movements]);
    }

    public function appointments(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte'), 403, 'Acesso não autorizado.');
        $rows = Appointment::query()
            ->with(['client', 'employee'])
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('scheduled_at', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('scheduled_at', '<=', $request->date('date_to')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest('scheduled_at')
            ->get()
            ->map(fn ($row) => [
                'title' => $row->title,
                'client' => $row->client?->name,
                'employee' => $row->employee?->name,
                'type' => $row->type,
                'status' => $row->status,
                'scheduled_at' => $row->scheduled_at?->toDateTimeString(),
            ])->all();

        return $this->respond($request, 'appointments.csv', $rows);
    }

    private function respond(Request $request, string $filename, array $rows)
    {
        return $request->query('export') === 'csv'
            ? $this->csv($filename, $rows)
            : $this->ok(['rows' => $rows]);
    }

    private function csv(string $filename, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($rows): void {
            $handle = fopen('php://output', 'w');
            if ($rows !== []) {
                fputcsv($handle, array_keys($rows[0]));
            }
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
