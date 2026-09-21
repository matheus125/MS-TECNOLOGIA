<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('system_settings')) {
            Schema::create('system_settings', function (Blueprint $table): void {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->string('type')->default('string');
                $table->string('group')->default('system')->index();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table): void {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
                $table->timestamp('expires_at')->nullable();
            });
        } elseif (! Schema::hasColumn('password_reset_tokens', 'expires_at')) {
            Schema::table('password_reset_tokens', function (Blueprint $table): void {
                $table->timestamp('expires_at')->nullable()->after('created_at');
            });
        }

        if (! Schema::hasTable('backup_logs')) {
            Schema::create('backup_logs', function (Blueprint $table): void {
                $table->id();
                $table->string('type')->default('database')->index();
                $table->string('status')->default('running')->index();
                $table->string('file_path')->nullable();
                $table->unsignedBigInteger('file_size')->nullable();
                $table->text('message')->nullable();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('finished_at')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_logs');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('system_settings');
    }
};
