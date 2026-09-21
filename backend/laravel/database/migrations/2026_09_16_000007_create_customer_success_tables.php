<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('customer_success_accounts')) {
            Schema::create('customer_success_accounts', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
                $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
                $table->foreignId('owner_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('status')->default('onboarding')->index();
                $table->string('health_mode')->default('manual');
                $table->string('manual_health')->nullable();
                $table->unsignedTinyInteger('health_score')->nullable();
                $table->text('notes')->nullable();
                $table->timestamp('last_contact_at')->nullable()->index();
                $table->timestamps();
                $table->unique(['tenant_id', 'client_id']);
                $table->index(['tenant_id', 'status']);
            });
        }

        if (! Schema::hasTable('customer_success_actions')) {
            Schema::create('customer_success_actions', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
                $table->foreignId('customer_success_account_id')->constrained('customer_success_accounts')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('type')->index();
                $table->string('status')->default('completed')->index();
                $table->text('description');
                $table->timestamp('performed_at');
                $table->json('metadata')->nullable();
                $table->timestamps();
                $table->index(['tenant_id', 'performed_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_success_actions');
        Schema::dropIfExists('customer_success_accounts');
    }
};
