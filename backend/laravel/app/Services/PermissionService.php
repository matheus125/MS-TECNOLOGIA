<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\RolePermission;
use App\Models\User;
use App\Models\UserPermission;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class PermissionService
{
    public function has(User $user, string $permission): bool
    {
        if (str_starts_with($permission, 'site_analytics.')) {
            if (! $user->isActive() || ! $user->hasRole('admin', 'super_admin')) return false;
            $msTenant = config('site_analytics.internal_tenant_id');
            // The explicit tenant setting is an optional hardening gate. In a
            // local/internal installation without that setting, an active
            // admin still has the requested admin-level access.
            if ($user->role !== 'super_admin' && $msTenant && (int) $user->tenant_id !== (int) $msTenant) return false;
            $id = Permission::where('name', $permission)->value('id');
            if (! $id) return false;
            $direct = UserPermission::where('user_id', $user->id)->where('permission_id', $id)->first();
            return $direct ? (bool) $direct->allowed : RolePermission::where('role', $user->role)->where('permission_id', $id)->exists();
        }
        if ($user->hasRole('super_admin', 'admin')) {
            return true;
        }

        $permissionModel = Permission::where('name', $permission)->first();
        if (! $permissionModel) {
            return false;
        }

        $direct = UserPermission::where('user_id', $user->id)
            ->where('permission_id', $permissionModel->id)
            ->first();

        if ($direct) {
            return (bool) $direct->allowed;
        }

        return RolePermission::where('role', $user->role)
            ->where('permission_id', $permissionModel->id)
            ->exists();
    }

    public function namesFor(User $user): Collection
    {
        if ($user->hasRole('super_admin', 'admin')) {
            return Permission::query()->pluck('name')->filter(fn ($name) => $this->has($user, $name))->values();
        }

        return Cache::remember("user_permissions:{$user->id}", 300, function () use ($user) {
            $rolePermissions = Permission::query()
                ->join('role_permissions', 'permissions.id', '=', 'role_permissions.permission_id')
                ->where('role_permissions.role', $user->role)
                ->pluck('permissions.name');

            $direct = Permission::query()
                ->join('user_permissions', 'permissions.id', '=', 'user_permissions.permission_id')
                ->where('user_permissions.user_id', $user->id)
                ->where('user_permissions.allowed', true)
                ->pluck('permissions.name');

            $denied = Permission::query()
                ->join('user_permissions', 'permissions.id', '=', 'user_permissions.permission_id')
                ->where('user_permissions.user_id', $user->id)
                ->where('user_permissions.allowed', false)
                ->pluck('permissions.name');

            return $rolePermissions->merge($direct)->unique()->diff($denied)->values();
        });
    }
}
