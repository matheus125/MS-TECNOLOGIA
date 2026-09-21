<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'client_id', 'owner_user_id', 'status', 'health_mode', 'manual_health', 'health_score', 'notes', 'last_contact_at'])]
class CustomerSuccessAccount extends Model
{
    use Concerns\BelongsToTenant;

    protected function casts(): array
    {
        return ['health_score' => 'integer', 'last_contact_at' => 'datetime'];
    }

    public function client(): BelongsTo { return $this->belongsTo(Client::class); }
    public function owner(): BelongsTo { return $this->belongsTo(User::class, 'owner_user_id'); }
    public function actions(): HasMany { return $this->hasMany(CustomerSuccessAction::class); }
}
