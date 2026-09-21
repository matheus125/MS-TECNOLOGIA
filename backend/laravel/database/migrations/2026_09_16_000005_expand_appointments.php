<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('appointments')) {
            Schema::table('appointments', function (Blueprint $table): void {
                if (! Schema::hasColumn('appointments', 'ends_at')) $table->timestamp('ends_at')->nullable()->after('scheduled_at')->index();
                if (! Schema::hasColumn('appointments', 'modality')) $table->string('modality')->nullable()->after('type');
                if (! Schema::hasColumn('appointments', 'timezone')) $table->string('timezone')->default('America/Manaus')->after('ends_at');
                if (! Schema::hasColumn('appointments', 'ticket_id')) $table->foreignId('ticket_id')->nullable()->after('client_id')->constrained('support_tickets')->nullOnDelete();
                if (! Schema::hasColumn('appointments', 'service_order_id')) $table->foreignId('service_order_id')->nullable()->after('ticket_id')->constrained('service_orders')->nullOnDelete();
                if (! Schema::hasColumn('appointments', 'service_project_id')) $table->foreignId('service_project_id')->nullable()->after('service_order_id')->constrained('services_projects')->nullOnDelete();
                if (! Schema::hasColumn('appointments', 'cancellation_reason')) $table->string('cancellation_reason')->nullable();
                if (! Schema::hasColumn('appointments', 'rescheduled_from_id')) $table->foreignId('rescheduled_from_id')->nullable()->constrained('appointments')->nullOnDelete();
            });
        }
        if (! Schema::hasTable('appointment_histories')) {
            Schema::create('appointment_histories', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
                $table->foreignId('appointment_id')->constrained('appointments')->cascadeOnDelete();
                $table->string('action')->index();
                $table->json('old_data')->nullable();
                $table->json('new_data')->nullable();
                $table->string('reason')->nullable();
                $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_histories');
    }
};
