<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StockItem\StockItemRequest;
use App\Models\StockItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\StockBalanceService;

class StockItemController extends ApiController
{
    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte', 'funcionario'), 403, 'Acesso não autorizado.');

        $query = StockItem::query()->latest();
        $query->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%'.$request->string('q').'%')->orWhere('sku', 'like', '%'.$request->string('q').'%'));
        $query->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->boolean('minimum'), fn ($query) => $query->whereColumn('quantity', '<=', 'minimum_quantity'));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(StockItemRequest $request)
    {
        $data = $request->validated();
        $initial = (float) ($data['quantity'] ?? 0);
        unset($data['quantity']);
        $item = DB::transaction(function () use ($data, $initial, $request): StockItem {
            $item = StockItem::create([...$data, 'quantity' => 0]);
            if ($initial > 0) {
                $item->movements()->create(['tenant_id' => $item->tenant_id, 'type' => 'ENTRY', 'quantity' => $initial, 'reason' => 'Saldo inicial', 'created_by' => $request->user()->id]);
                app(StockBalanceService::class)->synchronize($item);
            }
            return $item->fresh();
        });
        $this->audit($request, 'create_stock_item', 'stock', "Item {$item->name} criado.");

        return $this->created($item);
    }

    public function show(Request $request, StockItem $stockItem)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte', 'funcionario'), 403, 'Acesso não autorizado.');

        return $this->ok($stockItem->load('movements'));
    }

    public function update(StockItemRequest $request, StockItem $stockItem)
    {
        $stockItem->update($request->validated());
        $this->audit($request, 'update_stock_item', 'stock', "Item {$stockItem->id} atualizado.");

        return $this->ok($stockItem, 'Item atualizado.');
    }

    public function destroy(Request $request, StockItem $stockItem)
    {
        abort_unless($request->user()->hasRole('admin'), 403, 'Acesso não autorizado.');
        $stockItem->update(['status' => 'inactive']);

        return $this->ok($stockItem, 'Item inativado.');
    }
}
