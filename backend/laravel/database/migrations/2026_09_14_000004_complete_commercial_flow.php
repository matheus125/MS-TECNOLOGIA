<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table): void {
            if (! Schema::hasColumn('clients', 'origin')) {
                $table->string('origin', 40)->default('manual')->index()->after('status');
            }
        });
        Schema::table('client_pipeline', function (Blueprint $table): void {
            $table->foreignId('client_id')->nullable()->change();
            if (! Schema::hasColumn('client_pipeline', 'lead_id')) {
                $table->foreignId('lead_id')->nullable()->after('client_id')->constrained('leads')->nullOnDelete();
            }
        });
        if (! Schema::hasTable('client_pipeline_histories')) {
            Schema::create('client_pipeline_histories', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
                $table->foreignId('client_pipeline_id')->constrained('client_pipeline')->cascadeOnDelete();
                $table->string('from_stage')->nullable();
                $table->string('to_stage');
                $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->text('reason')->nullable();
                $table->timestamps();
                $table->index(['client_pipeline_id', 'created_at']);
            });
        }
        Schema::table('quotes', function (Blueprint $table): void {
            if (! Schema::hasColumn('quotes', 'tax')) {
                $table->decimal('tax', 12, 2)->default(0)->after('discount');
            }
            if (! Schema::hasColumn('quotes', 'notes')) {
                $table->text('notes')->nullable()->after('description');
            }
        });
        Schema::table('proposals', function (Blueprint $table): void {
            if (! Schema::hasColumn('proposals', 'quote_id')) {
                $table->foreignId('quote_id')->nullable()->after('client_id')->constrained('quotes')->nullOnDelete();
            }
            if (! Schema::hasColumn('proposals', 'client_pipeline_id')) {
                $table->foreignId('client_pipeline_id')->nullable()->after('quote_id')->constrained('client_pipeline')->nullOnDelete();
            }
            if (! Schema::hasColumn('proposals', 'version')) {
                $table->unsignedInteger('version')->default(1)->after('proposal_number');
            }
            if (! Schema::hasColumn('proposals', 'terms')) {
                $table->text('terms')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_pipeline_histories');
        foreach (['clients' => ['origin'], 'client_pipeline' => ['lead_id'], 'quotes' => ['tax', 'notes'], 'proposals' => ['quote_id', 'client_pipeline_id', 'version', 'terms']] as $tableName => $columns) {
            foreach ($columns as $column) {
                if (Schema::hasColumn($tableName, $column)) {
                    Schema::table($tableName, fn (Blueprint $table) => $table->dropColumn($column));
                }
            }
        }
    }
};
