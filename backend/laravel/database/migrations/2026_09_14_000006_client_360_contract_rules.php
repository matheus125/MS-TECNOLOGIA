<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('contracts', function (Blueprint $table): void {
            if (! Schema::hasColumn('contracts', 'contract_type')) $table->string('contract_type', 80)->nullable()->after('title');
            if (! Schema::hasColumn('contracts', 'periodicity')) $table->string('periodicity', 40)->nullable()->after('value');
            if (! Schema::hasColumn('contracts', 'conditions')) $table->text('conditions')->nullable()->after('periodicity');
            if (! Schema::hasColumn('contracts', 'responsible_user_id')) $table->foreignId('responsible_user_id')->nullable()->after('conditions')->constrained('users')->nullOnDelete();
            if (! Schema::hasColumn('contracts', 'renewed_from_id')) $table->foreignId('renewed_from_id')->nullable()->after('responsible_user_id')->constrained('contracts')->nullOnDelete();
            if (! Schema::hasColumn('contracts', 'accepted_at')) $table->timestamp('accepted_at')->nullable()->after('cancelled_at');
        });
        if (! Schema::hasTable('contract_status_histories')) {
            Schema::create('contract_status_histories', function (Blueprint $table): void {
                $table->id(); $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
                $table->foreignId('contract_id')->constrained('contracts')->cascadeOnDelete();
                $table->string('from_status')->nullable(); $table->string('to_status');
                $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->text('reason')->nullable(); $table->timestamps();
                $table->index(['contract_id', 'created_at']);
            });
        }
        if (! Schema::hasTable('contract_versions')) {
            Schema::create('contract_versions', function (Blueprint $table): void {
                $table->id(); $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
                $table->foreignId('contract_id')->constrained('contracts')->cascadeOnDelete();
                $table->unsignedInteger('version'); $table->json('snapshot');
                $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete(); $table->timestamps();
                $table->unique(['contract_id', 'version']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('contract_versions'); Schema::dropIfExists('contract_status_histories');
        foreach (['contract_type', 'periodicity', 'conditions', 'responsible_user_id', 'renewed_from_id', 'accepted_at'] as $column) {
            if (Schema::hasColumn('contracts', $column)) Schema::table('contracts', fn (Blueprint $table) => $table->dropColumn($column));
        }
    }
};
