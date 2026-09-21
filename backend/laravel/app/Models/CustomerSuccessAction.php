<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'customer_success_account_id', 'user_id', 'type', 'status', 'description', 'performed_at', 'metadata'])]
class CustomerSuccessAction extends Model
{
    use Concerns\BelongsToTenant;

    protected function casts(): array { return ['performed_at' => 'datetime', 'metadata' => 'array']; }
    public function account(): BelongsTo { return $this->belongsTo(CustomerSuccessAccount::class, 'customer_success_account_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
