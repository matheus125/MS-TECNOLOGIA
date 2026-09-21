<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('tenant_settings')) Schema::create('tenant_settings', function (Blueprint $table): void {
            $table->id(); $table->foreignId('tenant_id')->constrained()->cascadeOnDelete(); $table->string('key'); $table->text('value')->nullable(); $table->string('type')->default('string'); $table->timestamps(); $table->unique(['tenant_id', 'key']);
        });
        if (! Schema::hasTable('user_settings')) Schema::create('user_settings', function (Blueprint $table): void {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->string('key'); $table->text('value')->nullable(); $table->string('type')->default('string'); $table->timestamps(); $table->unique(['user_id', 'key']);
        });
    }
    public function down(): void { Schema::dropIfExists('user_settings'); Schema::dropIfExists('tenant_settings'); }
};
