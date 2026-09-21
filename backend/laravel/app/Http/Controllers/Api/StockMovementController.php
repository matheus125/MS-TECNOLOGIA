<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StockMovement\StockMovementRequest;
use App\Models\StockItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\StockBalanceService;

class StockMovementController extends ApiController
{
    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte', 'funcionario'), 403, 'Acesso não autorizado.');

        $query = StockMovement::query()->with(['stockItem', 'creator'])->latest();
        $query->when($request->filled('stock_item_id'), fn ($query) => $query->where('stock_item_id', $request->integer('stock_item_id')));
        $query->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')));
        $query->when($request->filled('date_from'), fn ($query) => $query->whereDate('created_at', '>=', $request->date('date_from')));
        $query->when($request->filled('date_to'), fn ($query) => $query->whereDate('created_at', '<=', $request->date('date_to')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(StockMovementRequest $request)
    {
        $movement = DB::transaction(function () use ($request) {
            $item = StockItem::lockForUpdate()->findOrFail($request->integer('stock_item_id'));
            $quantity = (float) $request->input('quantity');
            $type = match ($request->input('type')) {
                'in' => 'ENTRY',
                'out' => 'EXIT',
                'adjustment' => 'POSITIVE_ADJUSTMENT',
                default => $request->input('type'),
            };

            $movement = StockMovement::create([
                ...$request->validated(),
                'type' => $type,
                'created_by' => $request->user()->id,
            ]);
            app(StockBalanceService::class)->synchronize($item);
            return $movement;
        });

        $this->audit($request, 'create_stock_movement', 'stock', "Movimento de estoque {$movement->id} registrado.");

        return $this->created($movement->load('stockItem'));
    }

    public function reverse(Request $request, StockMovement $stockMovement)
    {
        abort_unless($request->user()->hasRole('admin'), 403, 'Acesso não autorizado.');
        abort_if($stockMovement->reversed_at, 422, 'Movimento já estornado.');
        DB::transaction(function () use ($request, $stockMovement): void {
            $locked = StockMovement::lockForUpdate()->findOrFail($stockMovement->id);
            abort_if($locked->reversed_at, 422, 'Movimento já estornado.');
            $locked->update(['reversed_at' => now(), 'reversed_by' => $request->user()->id, 'reversal_reason' => $request->input('reason')]);
            app(StockBalanceService::class)->synchronize($locked->stockItem()->lockForUpdate()->firstOrFail());
        });
        return $this->ok($stockMovement->fresh(), 'Movimento estornado.');
    }
}
