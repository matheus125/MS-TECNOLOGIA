<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('service_orders')) {
            Schema::table('service_orders', function (Blueprint $table): void {
                if (! Schema::hasColumn('service_orders', 'service_project_id')) {
                    $table->foreignId('service_project_id')->nullable()->after('client_id')->constrained('services_projects')->nullOnDelete();
                }
                if (! Schema::hasColumn('service_orders', 'diagnosis')) {
                    $table->text('diagnosis')->nullable()->after('description');
                }
                if (! Schema::hasColumn('service_orders', 'execution_description')) {
                    $table->text('execution_description')->nullable()->after('diagnosis');
                }
                if (! Schema::hasColumn('service_orders', 'accepted_at')) {
                    $table->timestamp('accepted_at')->nullable()->after('finished_at');
                }
                if (! Schema::hasColumn('service_orders', 'accepted_by')) {
                    $table->foreignId('accepted_by')->nullable()->after('accepted_at')->constrained('users')->nullOnDelete();
                }
            });
        }

        if (! Schema::hasTable('operational_status_histories')) {
            Schema::create('operational_status_histories', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
                $table->string('entity_type', 80)->index();
                $table->unsignedBigInteger('entity_id')->index();
                $table->string('old_status')->nullable();
                $table->string('new_status')->index();
                $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->json('metadata')->nullable();
                $table->timestamps();
                $table->index(['entity_type', 'entity_id']);
            });
        }

        if (Schema::hasTable('recurring_services') && Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table): void {
                $table->unique(['recurring_service_id', 'billing_reference'], 'invoice_recurring_competence_unique');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table): void {
                $table->dropUnique('invoice_recurring_competence_unique');
            });
        }

        Schema::dropIfExists('operational_status_histories');

        if (Schema::hasTable('service_orders')) {
            Schema::table('service_orders', function (Blueprint $table): void {
                foreach (['accepted_by', 'service_project_id'] as $column) {
                    if (Schema::hasColumn('service_orders', $column)) {
                        $table->dropForeign([$column]);
                        $table->dropColumn($column);
                    }
                }
                foreach (['accepted_at', 'execution_description', 'diagnosis'] as $column) {
                    if (Schema::hasColumn('service_orders', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
