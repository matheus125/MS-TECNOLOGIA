<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table): void {
            if (! Schema::hasColumn('leads', 'loss_reason')) $table->text('loss_reason')->nullable()->after('status');
        });
        if (! Schema::hasTable('lead_status_histories')) {
            Schema::create('lead_status_histories', function (Blueprint $table): void {
                $table->id(); $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
                $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
                $table->string('from_status')->nullable(); $table->string('to_status');
                $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->text('reason')->nullable(); $table->timestamps();
                $table->index(['lead_id', 'created_at']);
            });
        }
        Schema::table('client_pipeline', function (Blueprint $table): void {
            if (! Schema::hasColumn('client_pipeline', 'probability')) $table->decimal('probability', 5, 2)->nullable()->after('estimated_value');
            if (! Schema::hasColumn('client_pipeline', 'loss_reason')) $table->text('loss_reason')->nullable()->after('notes');
        });
        Schema::table('digital_acceptances', function (Blueprint $table): void {
            if (! Schema::hasColumn('digital_acceptances', 'tenant_id')) $table->foreignId('tenant_id')->nullable()->after('id')->constrained('tenants')->nullOnDelete();
            if (! Schema::hasColumn('digital_acceptances', 'version')) $table->unsignedInteger('version')->default(1)->after('related_id');
            if (! Schema::hasColumn('digital_acceptances', 'source')) $table->string('source', 40)->default('portal')->after('version');
        });
        if (! Schema::hasTable('proposal_versions')) {
            Schema::create('proposal_versions', function (Blueprint $table): void {
                $table->id(); $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
                $table->foreignId('proposal_id')->constrained('proposals')->cascadeOnDelete();
                $table->unsignedInteger('version'); $table->json('snapshot');
                $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->unique(['proposal_id', 'version']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('proposal_versions');
        Schema::dropIfExists('lead_status_histories');
        foreach (['leads' => ['loss_reason'], 'client_pipeline' => ['probability', 'loss_reason'], 'digital_acceptances' => ['tenant_id', 'version', 'source']] as $tableName => $columns) {
            foreach ($columns as $column) if (Schema::hasColumn($tableName, $column)) Schema::table($tableName, fn (Blueprint $table) => $table->dropColumn($column));
        }
    }
};
