<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'stock_item_id', 'type', 'quantity', 'reason', 'related_type', 'related_id', 'created_by', 'reversed_at', 'reversed_by', 'reversal_reason'])]
class StockMovement extends Model
{
    use \App\Models\Concerns\BelongsToTenant;

    public function stockItem(): BelongsTo
    {
        return $this->belongsTo(StockItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
