<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['stock_items', 'stock_movements'] as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName): void {
                    if (! Schema::hasColumn($tableName, 'tenant_id')) $table->foreignId('tenant_id')->nullable()->after('id')->constrained('tenants')->nullOnDelete();
                    if ($tableName === 'stock_movements' && ! Schema::hasColumn($tableName, 'reversed_at')) $table->timestamp('reversed_at')->nullable()->index();
                    if ($tableName === 'stock_movements' && ! Schema::hasColumn($tableName, 'reversed_by')) $table->foreignId('reversed_by')->nullable()->constrained('users')->nullOnDelete();
                    if ($tableName === 'stock_movements' && ! Schema::hasColumn($tableName, 'reversal_reason')) $table->string('reversal_reason')->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('stock_movements')) {
            Schema::table('stock_movements', function (Blueprint $table): void {
                foreach (['reversed_by', 'tenant_id'] as $foreign) if (Schema::hasColumn('stock_movements', $foreign)) $table->dropForeign([$foreign]);
                foreach (['reversed_at', 'reversed_by', 'reversal_reason', 'tenant_id'] as $column) if (Schema::hasColumn('stock_movements', $column)) $table->dropColumn($column);
            });
        }
        if (Schema::hasTable('stock_items') && Schema::hasColumn('stock_items', 'tenant_id')) {
            Schema::table('stock_items', function (Blueprint $table): void { $table->dropForeign(['tenant_id']); $table->dropColumn('tenant_id'); });
        }
    }
};
