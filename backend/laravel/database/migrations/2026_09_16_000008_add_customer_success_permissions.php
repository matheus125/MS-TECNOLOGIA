<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([['customer_success.view', 'view'], ['customer_success.manage', 'manage'], ['customer_success.actions', 'actions']] as [$name, $action]) {
            $permissionId = DB::table('permissions')->where('name', $name)->value('id');
            $permissionId ??= DB::table('permissions')->insertGetId(['name' => $name, 'module' => 'customer_success', 'description' => 'Permissão '.$name, 'created_at' => now(), 'updated_at' => now()]);
            foreach (['admin', 'customer_success'] as $role) {
                DB::table('role_permissions')->updateOrInsert(['role' => $role, 'permission_id' => $permissionId], ['created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        $ids = DB::table('permissions')->whereIn('name', ['customer_success.view', 'customer_success.manage', 'customer_success.actions'])->pluck('id');
        DB::table('role_permissions')->whereIn('permission_id', $ids)->delete();
        DB::table('permissions')->whereIn('id', $ids)->delete();
    }
};
