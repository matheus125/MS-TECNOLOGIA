<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('integration_webhook_events')) {
            Schema::create('integration_webhook_events', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
                $table->string('provider');
                $table->string('event_id');
                $table->string('event_type')->nullable();
                $table->string('status')->default('received')->index();
                $table->boolean('signature_valid')->default(false);
                $table->json('payload');
                $table->timestamp('received_at');
                $table->timestamp('processed_at')->nullable();
                $table->text('error')->nullable();
                $table->timestamps();
                $table->unique(['provider', 'event_id']);
                $table->index(['provider', 'status']);
            });
        }
    }

    public function down(): void { Schema::dropIfExists('integration_webhook_events'); }
};
