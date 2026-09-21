<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('employees')) {
            Schema::table('employees', function (Blueprint $table): void {
                if (! Schema::hasColumn('employees', 'employee_code')) {
                    $table->string('employee_code', 30)->nullable()->after('id');
                }
                if (! Schema::hasColumn('employees', 'manager_id')) {
                    $table->foreignId('manager_id')->nullable()->after('department')->constrained('employees')->nullOnDelete();
                }
                if (! Schema::hasColumn('employees', 'termination_date')) {
                    $table->date('termination_date')->nullable()->after('admission_date');
                }
            });
            $existing = DB::table('employees')->whereNull('employee_code')->orderBy('id')->get(['id']);
            foreach ($existing as $employee) {
                DB::table('employees')->where('id', $employee->id)->update(['employee_code' => 'FUN-'.now()->format('Y').'-'.str_pad((string) $employee->id, 4, '0', STR_PAD_LEFT)]);
            }
            Schema::table('employees', function (Blueprint $table): void {
                $table->unique(['tenant_id', 'employee_code'], 'employees_tenant_code_unique');
            });
        }

        $hrTables = ['job_applications', 'time_entries', 'work_shifts', 'vacations', 'employee_benefits', 'payrolls', 'employee_onboardings', 'employee_offboardings', 'employee_documents', 'employee_tasks'];
        if (Schema::hasTable('job_applications')) {
            Schema::table('job_applications', function (Blueprint $table): void {
                if (! Schema::hasColumn('job_applications', 'employee_id')) {
                    $table->foreignId('employee_id')->nullable()->after('reviewed_by')->constrained('employees')->nullOnDelete();
                }
            });
        }
        foreach ($hrTables as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->foreignId('tenant_id')->nullable()->after('id')->constrained('tenants')->nullOnDelete();
                });
            }
        }

        if (Schema::hasTable('hr_status_histories') === false) {
            Schema::create('hr_status_histories', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
                $table->string('entity_type', 80)->index();
                $table->unsignedBigInteger('entity_id')->index();
                $table->string('old_status')->nullable();
                $table->string('new_status')->index();
                $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->text('reason')->nullable();
                $table->timestamps();
                $table->index(['entity_type', 'entity_id']);
            });
        }

        if (Schema::hasTable('payrolls')) {
            Schema::table('payrolls', function (Blueprint $table): void {
                $table->unique(['tenant_id', 'employee_id', 'reference_month'], 'payroll_employee_month_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_status_histories');
        if (Schema::hasTable('payrolls')) {
            Schema::table('payrolls', function (Blueprint $table): void {
                $table->dropUnique('payroll_employee_month_unique');
            });
        }
        if (Schema::hasTable('employees')) {
            Schema::table('employees', function (Blueprint $table): void {
                $table->dropUnique('employees_tenant_code_unique');
                foreach (['manager_id'] as $column) {
                    if (Schema::hasColumn('employees', $column)) {
                        $table->dropForeign([$column]);
                    }
                }
                foreach (['employee_code', 'manager_id', 'termination_date'] as $column) {
                    if (Schema::hasColumn('employees', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
        foreach (['job_applications', 'time_entries', 'work_shifts', 'vacations', 'employee_benefits', 'payrolls', 'employee_onboardings', 'employee_offboardings', 'employee_documents', 'employee_tasks'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->dropForeign(['tenant_id']);
                    $table->dropColumn('tenant_id');
                });
            }
        }
    }
};
