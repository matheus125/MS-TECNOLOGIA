<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['company_name', 'trade_name', 'document', 'responsible_name', 'responsible_email', 'responsible_phone', 'selected_plan_id', 'status', 'token', 'approved_at', 'activated_tenant_id', 'activated_admin_id', 'activated_at'])]
class TenantRegistration extends Model
{
    protected function casts(): array
    {
        return ['approved_at' => 'datetime', 'activated_at' => 'datetime'];
    }
}
