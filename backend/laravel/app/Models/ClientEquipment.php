<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'client_id', 'name', 'brand', 'model', 'serial_number', 'patrimony_number', 'description', 'status', 'installation_date', 'warranty_until'])]
class ClientEquipment extends Model
{
    use \App\Models\Concerns\BelongsToTenant;
    protected $table = 'client_equipments';

    protected function casts(): array
    {
        return [
            'installation_date' => 'date',
            'warranty_until' => 'date',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function maintenanceHistories(): HasMany
    {
        return $this->hasMany(EquipmentMaintenanceHistory::class, 'equipment_id');
    }
}
