<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\RolePermission;
use Illuminate\Database\Seeder;

class SecurityPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'clients.view', 'clients.create', 'clients.update', 'clients.delete',
            'invoices.view', 'invoices.create', 'invoices.update', 'invoices.delete',
            'tickets.view', 'tickets.create', 'tickets.update', 'tickets.reply',
            'settings.view', 'settings.update',
            'backups.view', 'backups.run', 'backups.download',
            'security.view', 'permissions.manage', 'tenants.manage', 'plans.manage',
        ];

        foreach ($permissions as $name) {
            $permission = Permission::updateOrCreate(['name' => $name], [
                'module' => str($name)->before('.')->toString(),
                'description' => "Permissão {$name}",
            ]);

            foreach (['admin', 'super_admin'] as $role) {
                RolePermission::firstOrCreate([
                    'role' => $role,
                    'permission_id' => $permission->id,
                ]);
            }
        }
    }
}
