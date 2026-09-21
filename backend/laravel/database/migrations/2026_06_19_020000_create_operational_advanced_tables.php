<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('recurring_services')) {
            Schema::create('recurring_services', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('client_id')->constrained()->cascadeOnDelete();
                $table->foreignId('service_project_id')->nullable()->constrained('services_projects')->nullOnDelete();
                $table->string('description');
                $table->decimal('monthly_value', 12, 2);
                $table->unsignedTinyInteger('billing_day')->default(1);
                $table->date('next_billing_date')->index();
                $table->string('status')->default('active')->index();
                $table->timestamps();
            });
        }

        Schema::table('invoices', function (Blueprint $table): void {
            if (! Schema::hasColumn('invoices', 'recurring_service_id')) {
                $table->foreignId('recurring_service_id')->nullable()->after('client_id')->constrained('recurring_services')->nullOnDelete();
            }

            if (! Schema::hasColumn('invoices', 'billing_reference')) {
                $table->string('billing_reference')->nullable()->after('recurring_service_id')->index();
            }
        });

        Schema::table('documents', function (Blueprint $table): void {
            if (! Schema::hasColumn('documents', 'category')) {
                $table->string('category')->default('other')->after('visibility')->index();
            }

            if (! Schema::hasColumn('documents', 'expires_at')) {
                $table->date('expires_at')->nullable()->after('category')->index();
            }

            if (! Schema::hasColumn('documents', 'related_type')) {
                $table->string('related_type')->nullable()->after('expires_at')->index();
            }

            if (! Schema::hasColumn('documents', 'related_id')) {
                $table->unsignedBigInteger('related_id')->nullable()->after('related_type')->index();
            }
        });

        if (! Schema::hasTable('support_ticket_attachments')) {
            Schema::create('support_ticket_attachments', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('ticket_id')->constrained('support_tickets')->cascadeOnDelete();
                $table->foreignId('message_id')->nullable()->constrained('support_ticket_messages')->nullOnDelete();
                $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('file_path');
                $table->string('file_name');
                $table->string('file_type')->nullable();
                $table->unsignedBigInteger('file_size')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('support_ticket_status_histories')) {
            Schema::create('support_ticket_status_histories', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('ticket_id')->constrained('support_tickets')->cascadeOnDelete();
                $table->string('old_status')->nullable();
                $table->string('new_status')->index();
                $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->text('comment')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }

        if (! Schema::hasTable('financial_histories')) {
            Schema::create('financial_histories', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('invoice_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('action')->index();
                $table->text('description')->nullable();
                $table->json('old_data')->nullable();
                $table->json('new_data')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_histories');
        Schema::dropIfExists('support_ticket_status_histories');
        Schema::dropIfExists('support_ticket_attachments');
        Schema::dropIfExists('recurring_services');
    }
};
