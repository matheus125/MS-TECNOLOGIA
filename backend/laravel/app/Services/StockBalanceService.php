<?php

namespace App\Services;

use App\Models\StockItem;
use App\Models\StockMovement;

class StockBalanceService
{
    public function signed(string $type, float $quantity): float
    {
        return match ($type) {
            'in', 'ENTRY', 'POSITIVE_ADJUSTMENT', 'RETURN' => abs($quantity),
            'out', 'EXIT', 'OS_CONSUMPTION', 'NEGATIVE_ADJUSTMENT' => -abs($quantity),
            default => throw new \InvalidArgumentException('Tipo de movimento de estoque inválido.'),
        };
    }

    public function balance(StockItem $item): float
    {
        return (float) StockMovement::query()->where('stock_item_id', $item->id)->whereNull('reversed_at')->get()->sum(fn (StockMovement $movement) => $this->signed($movement->type, (float) $movement->quantity));
    }

    public function synchronize(StockItem $item): float
    {
        $balance = $this->balance($item);
        abort_if($balance < 0, 422, 'O saldo do estoque não pode ficar negativo.');
        $item->update(['quantity' => $balance]);

        return $balance;
    }
}
