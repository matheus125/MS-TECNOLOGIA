<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['support_ticket_attachments', 'employee_task_attachments'] as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->foreignId('tenant_id')->nullable()->after('id')->constrained('tenants')->nullOnDelete();
                });
            }
        }
        if (Schema::hasTable('support_ticket_attachments')) {
            DB::table('support_ticket_attachments')->whereNull('tenant_id')->orderBy('id')->eachById(function (object $attachment): void {
                $tenantId = DB::table('support_tickets')->where('id', $attachment->ticket_id)->value('tenant_id');
                if ($tenantId) DB::table('support_ticket_attachments')->where('id', $attachment->id)->update(['tenant_id' => $tenantId]);
            });
        }
        if (Schema::hasTable('employee_task_attachments')) {
            DB::table('employee_task_attachments')->whereNull('tenant_id')->orderBy('id')->eachById(function (object $attachment): void {
                $tenantId = DB::table('employee_tasks')->where('id', $attachment->task_id)->value('tenant_id');
                if ($tenantId) DB::table('employee_task_attachments')->where('id', $attachment->id)->update(['tenant_id' => $tenantId]);
            });
        }
    }

    public function down(): void
    {
        foreach (['support_ticket_attachments', 'employee_task_attachments'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->dropForeign(['tenant_id']);
                    $table->dropColumn('tenant_id');
                });
            }
        }
    }
};
