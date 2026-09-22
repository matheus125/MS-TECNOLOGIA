<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $fillable = ['tenant_id', 'stock_item_id', 'type', 'quantity', 'reason', 'related_type', 'related_id', 'created_by', 'reversed_at', 'reversed_by', 'reversal_reason'];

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
