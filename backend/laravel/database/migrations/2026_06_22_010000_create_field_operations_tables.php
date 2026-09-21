<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('appointments')) {
            Schema::create('appointments', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
                $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('type')->default('meeting')->index();
                $table->string('status')->default('scheduled')->index();
                $table->timestamp('scheduled_at')->index();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('finished_at')->nullable();
                $table->string('location')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('client_equipments')) {
            Schema::create('client_equipments', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
                $table->foreignId('client_id')->constrained()->cascadeOnDelete();
                $table->string('name');
                $table->string('brand')->nullable();
                $table->string('model')->nullable();
                $table->string('serial_number')->nullable()->index();
                $table->string('patrimony_number')->nullable()->index();
                $table->text('description')->nullable();
                $table->string('status')->default('active')->index();
                $table->date('installation_date')->nullable();
                $table->date('warranty_until')->nullable()->index();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('support_tickets') && ! Schema::hasColumn('support_tickets', 'equipment_id')) {
            Schema::table('support_tickets', function (Blueprint $table): void {
                $table->foreignId('equipment_id')->nullable()->after('client_id')->constrained('client_equipments')->nullOnDelete();
            });
        }

        if (! Schema::hasTable('service_orders')) {
            Schema::create('service_orders', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
                $table->foreignId('client_id')->constrained()->cascadeOnDelete();
                $table->foreignId('ticket_id')->nullable()->constrained('support_tickets')->nullOnDelete();
                $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('equipment_id')->nullable()->constrained('client_equipments')->nullOnDelete();
                $table->string('number')->unique();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('service_type')->nullable()->index();
                $table->string('status')->default('open')->index();
                $table->timestamp('scheduled_at')->nullable()->index();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('finished_at')->nullable();
                $table->text('technical_report')->nullable();
                $table->string('client_signature_path')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('equipment_maintenance_histories')) {
            Schema::create('equipment_maintenance_histories', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('equipment_id');
                $table->unsignedBigInteger('service_order_id')->nullable();
                $table->unsignedBigInteger('ticket_id')->nullable();
                $table->unsignedBigInteger('performed_by')->nullable();
                $table->text('description');
                $table->string('maintenance_type')->default('corrective')->index();
                $table->timestamp('performed_at')->index();
                $table->timestamps();

                $table->foreign('equipment_id', 'eq_maint_equipment_fk')->references('id')->on('client_equipments')->cascadeOnDelete();
                $table->foreign('service_order_id', 'eq_maint_so_fk')->references('id')->on('service_orders')->nullOnDelete();
                $table->foreign('ticket_id', 'eq_maint_ticket_fk')->references('id')->on('support_tickets')->nullOnDelete();
                $table->foreign('performed_by', 'eq_maint_user_fk')->references('id')->on('users')->nullOnDelete();
            });
        }

        if (! Schema::hasTable('stock_items')) {
            Schema::create('stock_items', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->string('sku')->nullable()->unique();
                $table->string('category')->nullable()->index();
                $table->string('unit')->default('un');
                $table->decimal('quantity', 12, 2)->default(0);
                $table->decimal('minimum_quantity', 12, 2)->default(0);
                $table->string('status')->default('active')->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('stock_movements')) {
            Schema::create('stock_movements', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('stock_item_id')->constrained('stock_items')->cascadeOnDelete();
                $table->string('type')->index();
                $table->decimal('quantity', 12, 2);
                $table->text('reason')->nullable();
                $table->string('related_type')->nullable()->index();
                $table->unsignedBigInteger('related_id')->nullable()->index();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('service_order_items')) {
            Schema::create('service_order_items', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('service_order_id')->constrained('service_orders')->cascadeOnDelete();
                $table->foreignId('stock_item_id')->constrained('stock_items')->restrictOnDelete();
                $table->decimal('quantity', 12, 2);
                $table->decimal('unit_value', 12, 2)->default(0);
                $table->decimal('total_value', 12, 2)->default(0);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('contracts')) {
            Schema::table('contracts', function (Blueprint $table): void {
                if (! Schema::hasColumn('contracts', 'renewal_type')) {
                    $table->string('renewal_type')->default('manual')->after('file_path')->index();
                }
                if (! Schema::hasColumn('contracts', 'auto_renew')) {
                    $table->boolean('auto_renew')->default(false)->after('renewal_type');
                }
                if (! Schema::hasColumn('contracts', 'notice_days_before_expiration')) {
                    $table->unsignedSmallInteger('notice_days_before_expiration')->default(30)->after('auto_renew');
                }
                if (! Schema::hasColumn('contracts', 'cancellation_reason')) {
                    $table->text('cancellation_reason')->nullable()->after('notice_days_before_expiration');
                }
                if (! Schema::hasColumn('contracts', 'cancelled_at')) {
                    $table->timestamp('cancelled_at')->nullable()->after('cancellation_reason');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('service_order_items');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('stock_items');
        Schema::dropIfExists('equipment_maintenance_histories');
        Schema::dropIfExists('service_orders');
        Schema::dropIfExists('client_equipments');
        Schema::dropIfExists('appointments');
    }
};
