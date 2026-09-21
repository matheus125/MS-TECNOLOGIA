<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['tenant_id', 'user_id', 'name', 'document', 'phone', 'email', 'company_name', 'company_document', 'address', 'city', 'state', 'zip_code', 'status', 'origin'])]
class Client extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'client_user')->withTimestamps();
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function contracts(): HasMany { return $this->hasMany(Contract::class); }
    public function projects(): HasMany { return $this->hasMany(ServiceProject::class); }
    public function recurringServices(): HasMany { return $this->hasMany(RecurringService::class); }
    public function serviceOrders(): HasMany { return $this->hasMany(ServiceOrder::class); }
    public function equipments(): HasMany { return $this->hasMany(ClientEquipment::class); }
    public function documents(): HasMany { return $this->hasMany(Document::class); }
    public function activities(): HasMany { return $this->hasMany(ClientActivity::class); }
    public function proposals(): HasMany { return $this->hasMany(Proposal::class); }
    public function quotes(): HasMany { return $this->hasMany(Quote::class); }
}
