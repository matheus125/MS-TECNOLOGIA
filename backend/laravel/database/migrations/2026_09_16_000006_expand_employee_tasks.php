<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('employee_tasks')) {
            Schema::table('employee_tasks', function (Blueprint $table): void {
                if (! Schema::hasColumn('employee_tasks', 'started_at')) $table->timestamp('started_at')->nullable();
                if (! Schema::hasColumn('employee_tasks', 'completed_at')) $table->timestamp('completed_at')->nullable();
                if (! Schema::hasColumn('employee_tasks', 'blocked_reason')) $table->text('blocked_reason')->nullable();
                if (! Schema::hasColumn('employee_tasks', 'reopened_count')) $table->unsignedInteger('reopened_count')->default(0);
            });
        }
        if (! Schema::hasTable('employee_task_status_histories')) {
            Schema::create('employee_task_status_histories', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
                $table->foreignId('task_id')->constrained('employee_tasks')->cascadeOnDelete();
                $table->string('from_status')->nullable();
                $table->string('to_status');
                $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('reason')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_task_status_histories');
    }
};
