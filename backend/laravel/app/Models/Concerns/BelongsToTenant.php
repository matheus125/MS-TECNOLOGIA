<?php

namespace App\Models\Concerns;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder): void {
            $tenantId = app()->bound('currentTenantId') ? app('currentTenantId') : null;

            if ($tenantId) {
                $builder->where($builder->getModel()->getTable().'.tenant_id', $tenantId);
            }
        });

        static::creating(function ($model): void {
            if ($model->tenant_id !== null || (property_exists($model, 'role') && $model->role === 'super_admin')) {
                return;
            }

            $tenantId = app()->bound('currentTenantId') ? app('currentTenantId') : null;
            $model->tenant_id = $tenantId ?: Tenant::query()->where('status', 'active')->value('id');
        });
    }
}
