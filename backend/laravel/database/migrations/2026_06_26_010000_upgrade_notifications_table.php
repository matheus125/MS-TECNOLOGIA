<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->text('message');
                $table->string('type')->default('info')->index();
                $table->string('module')->nullable()->index();
                $table->string('related_type')->nullable()->index();
                $table->unsignedBigInteger('related_id')->nullable()->index();
                $table->timestamp('read_at')->nullable()->index();
                $table->timestamps();
                $table->index(['user_id', 'read_at']);
                $table->index(['tenant_id', 'user_id']);
            });

            return;
        }

        Schema::table('notifications', function (Blueprint $table): void {
            if (! Schema::hasColumn('notifications', 'tenant_id')) {
                $table->foreignId('tenant_id')->nullable()->after('id')->constrained('tenants')->nullOnDelete();
            }

            if (! Schema::hasColumn('notifications', 'module')) {
                $table->string('module')->nullable()->after('type')->index();
            }

            if (! Schema::hasColumn('notifications', 'related_type')) {
                $table->string('related_type')->nullable()->after('module')->index();
            }

            if (! Schema::hasColumn('notifications', 'related_id')) {
                $table->unsignedBigInteger('related_id')->nullable()->after('related_type')->index();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('notifications')) {
            return;
        }

        Schema::table('notifications', function (Blueprint $table): void {
            foreach (['module', 'related_type', 'related_id'] as $column) {
                if (Schema::hasColumn('notifications', $column)) {
                    $table->dropColumn($column);
                }
            }

            if (Schema::hasColumn('notifications', 'tenant_id')) {
                $table->dropConstrainedForeignId('tenant_id');
            }
        });
    }
};
