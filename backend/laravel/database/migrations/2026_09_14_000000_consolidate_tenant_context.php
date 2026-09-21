<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tenants')) {
            Schema::create('tenants', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('document')->nullable();
                $table->string('domain')->nullable()->index();
                $table->string('status')->default('active')->index();
                $table->timestamps();
            });
        }

        $defaultTenantId = DB::table('tenants')->where('status', 'active')->value('id');

        if (! $defaultTenantId) {
            $defaultTenantId = DB::table('tenants')->insertGetId([
                'name' => 'MS Tecnologia (Interno)',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $tenantTables = [
            'users', 'clients', 'employees', 'support_tickets', 'invoices', 'contracts',
            'documents', 'services_projects', 'proposals', 'appointments', 'service_orders',
            'client_equipments', 'notifications', 'subscriptions', 'saas_payments',
            'stock_items', 'cash_flows', 'expenses',
        ];

        foreach ($tenantTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'tenant_id')) {
                DB::table($tableName)->whereNull('tenant_id')->update(['tenant_id' => $defaultTenantId]);
            }
        }
    }

    public function down(): void
    {
        // Tenant ownership is retained on rollback to avoid orphaning existing data.
    }
};
