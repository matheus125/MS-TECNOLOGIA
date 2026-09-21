<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('leads')) {
            Schema::create('leads', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('email')->index();
                $table->string('phone')->nullable();
                $table->string('company_name')->nullable();
                $table->string('document')->nullable();
                $table->string('source')->default('site')->index();
                $table->string('interest')->nullable()->index();
                $table->text('message')->nullable();
                $table->string('status')->default('new')->index();
                $table->foreignId('converted_client_id')->nullable()->constrained('clients')->nullOnDelete();
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('public_support_requests')) {
            Schema::create('public_support_requests', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('email')->index();
                $table->string('phone')->nullable();
                $table->string('company_name')->nullable();
                $table->string('subject');
                $table->text('message');
                $table->string('status')->default('new')->index();
                $table->foreignId('converted_ticket_id')->nullable()->constrained('support_tickets')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('quotes')) {
            Schema::create('quotes', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
                $table->string('quote_number')->unique();
                $table->string('title');
                $table->text('description')->nullable();
                $table->decimal('subtotal', 12, 2)->default(0);
                $table->decimal('discount', 12, 2)->default(0);
                $table->decimal('total', 12, 2)->default(0);
                $table->date('valid_until')->nullable()->index();
                $table->string('status')->default('draft')->index();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->timestamp('rejected_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('quote_items')) {
            Schema::create('quote_items', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('quote_id')->constrained()->cascadeOnDelete();
                $table->string('description');
                $table->decimal('quantity', 12, 2)->default(1);
                $table->decimal('unit_value', 12, 2)->default(0);
                $table->decimal('total_value', 12, 2)->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('digital_acceptances')) {
            Schema::create('digital_acceptances', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
                $table->string('related_type')->index();
                $table->unsignedBigInteger('related_id')->index();
                $table->string('accepted_name');
                $table->string('accepted_email');
                $table->string('ip_address')->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamp('accepted_at');
                $table->timestamps();
                $table->unique(['related_type', 'related_id', 'accepted_email'], 'digital_acceptance_unique');
            });
        }

        if (! Schema::hasTable('job_applications')) {
            Schema::create('job_applications', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('email')->index();
                $table->string('phone')->nullable();
                $table->string('position')->nullable()->index();
                $table->string('resume_path')->nullable();
                $table->text('message')->nullable();
                $table->string('status')->default('new')->index();
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('digital_acceptances');
        Schema::dropIfExists('quote_items');
        Schema::dropIfExists('quotes');
        Schema::dropIfExists('public_support_requests');
        Schema::dropIfExists('leads');
    }
};
