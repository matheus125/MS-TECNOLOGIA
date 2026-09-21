<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('employee_tasks') && ! Schema::hasColumn('employee_tasks', 'service_project_id')) {
            Schema::table('employee_tasks', function (Blueprint $table): void {
                $table->foreignId('service_project_id')->nullable()->after('employee_id')->constrained('services_projects')->nullOnDelete();
                $table->index('service_project_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('employee_tasks') && Schema::hasColumn('employee_tasks', 'service_project_id')) {
            Schema::table('employee_tasks', function (Blueprint $table): void {
                $table->dropForeign(['service_project_id']);
                $table->dropColumn('service_project_id');
            });
        }
    }
};
