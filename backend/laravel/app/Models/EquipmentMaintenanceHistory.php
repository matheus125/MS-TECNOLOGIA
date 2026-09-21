<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['equipment_id', 'service_order_id', 'ticket_id', 'performed_by', 'description', 'maintenance_type', 'performed_at'])]
class EquipmentMaintenanceHistory extends Model
{
    protected function casts(): array
    {
        return ['performed_at' => 'datetime'];
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(ClientEquipment::class, 'equipment_id');
    }

    public function serviceOrder(): BelongsTo
    {
        return $this->belongsTo(ServiceOrder::class);
    }
}
