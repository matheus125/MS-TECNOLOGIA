<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['audit_logs', 'internal_notes', 'user_sessions', 'security_events'] as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->foreignId('tenant_id')->nullable()->after('id')->constrained('tenants')->nullOnDelete();
                });
            }
        }

        $roles = ['super_admin', 'admin', 'cliente', 'suporte', 'financeiro', 'funcionario', 'rh', 'comercial', 'customer_success', 'compliance'];
        $permissions = [
            'clients' => ['view', 'create', 'update', 'delete'],
            'leads' => ['view', 'create', 'update', 'delete'],
            'quotes' => ['view', 'create', 'update', 'approve', 'reject'],
            'proposals' => ['view', 'create', 'update', 'approve', 'reject'],
            'contracts' => ['view', 'create', 'update', 'approve'],
            'tickets' => ['view', 'create', 'update', 'assign', 'reply'],
            'invoices' => ['view', 'create', 'update', 'cancel'],
            'finance.payments' => ['view', 'create', 'reverse'],
            'employees' => ['view', 'create', 'update', 'delete'],
            'tasks' => ['view', 'create', 'update', 'complete'],
            'time_entries' => ['view', 'create', 'update'],
            'vacations' => ['view', 'create', 'approve', 'cancel'],
            'payrolls' => ['view', 'create', 'approve', 'pay'],
            'documents' => ['view', 'create', 'download', 'delete'],
            'audit' => ['view'],
            'security' => ['view'],
            'permissions' => ['manage'],
            'tenants' => ['manage'],
            'plans' => ['manage'],
        ];
        $roleModules = [
            'cliente' => ['clients.view', 'quotes.view', 'proposals.view', 'tickets.view', 'tickets.create', 'invoices.view', 'documents.view', 'documents.download'],
            'suporte' => ['clients.view', 'tickets.view', 'tickets.create', 'tickets.update', 'tickets.reply', 'documents.view'],
            'financeiro' => ['clients.view', 'invoices.view', 'invoices.create', 'invoices.update', 'finance.payments.view', 'finance.payments.create', 'finance.payments.reverse', 'documents.view'],
            'funcionario' => ['employees.view', 'tasks.view', 'tasks.update', 'tasks.complete', 'time_entries.view', 'time_entries.create', 'vacations.view', 'vacations.create', 'payrolls.view', 'documents.view'],
            'rh' => ['employees.view', 'employees.create', 'employees.update', 'employees.delete', 'time_entries.view', 'vacations.view', 'vacations.create', 'vacations.approve', 'vacations.cancel', 'payrolls.view', 'payrolls.create', 'payrolls.approve', 'payrolls.pay', 'documents.view'],
            'comercial' => ['clients.view', 'clients.create', 'clients.update', 'leads.view', 'leads.create', 'leads.update', 'quotes.view', 'quotes.create', 'quotes.update', 'quotes.approve', 'proposals.view', 'proposals.create', 'proposals.update', 'contracts.view'],
            'customer_success' => ['clients.view', 'tickets.view', 'contracts.view', 'documents.view'],
            'compliance' => ['audit.view', 'security.view', 'documents.view'],
        ];

        foreach ($permissions as $module => $actions) {
            foreach ($actions as $action) {
                $name = $module.'.'.$action;
                $permissionId = DB::table('permissions')->where('name', $name)->value('id');
                if (! $permissionId) {
                    $permissionId = DB::table('permissions')->insertGetId(['name' => $name, 'module' => $module, 'description' => 'Permissão '.$name, 'created_at' => now(), 'updated_at' => now()]);
                }
                foreach ($roles as $role) {
                    if ($role === 'admin' || $role === 'super_admin' || in_array($name, $roleModules[$role] ?? [], true)) {
                        DB::table('role_permissions')->updateOrInsert(['role' => $role, 'permission_id' => $permissionId], ['created_at' => now(), 'updated_at' => now()]);
                    }
                }
            }
        }
    }

    public function down(): void
    {
        foreach (['audit_logs', 'internal_notes', 'user_sessions', 'security_events'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->dropForeign(['tenant_id']);
                    $table->dropColumn('tenant_id');
                });
            }
        }
    }
};
