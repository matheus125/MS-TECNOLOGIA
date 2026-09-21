<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('job_applications') && ! Schema::hasColumn('job_applications', 'employee_id')) {
            Schema::table('job_applications', function (Blueprint $table): void {
                $table->foreignId('employee_id')->nullable()->after('reviewed_by')->constrained('employees')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('job_applications') && Schema::hasColumn('job_applications', 'employee_id')) {
            Schema::table('job_applications', function (Blueprint $table): void {
                $table->dropForeign(['employee_id']);
                $table->dropColumn('employee_id');
            });
        }
    }
};
