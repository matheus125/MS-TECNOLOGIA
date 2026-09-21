<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['quote_id', 'description', 'quantity', 'unit_value', 'total_value'])]
class QuoteItem extends Model
{
    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }
}
