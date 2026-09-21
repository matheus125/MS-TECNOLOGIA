<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table): void {
                if (! Schema::hasColumn('invoices', 'origin')) {
                    $table->string('origin', 40)->nullable()->after('description')->index();
                }
                if (! Schema::hasColumn('invoices', 'competence')) {
                    $table->string('competence', 7)->nullable()->after('origin')->index();
                }
            });
        }

        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table): void {
                if (! Schema::hasColumn('payments', 'tenant_id')) {
                    $table->foreignId('tenant_id')->nullable()->after('id')->constrained('tenants')->nullOnDelete();
                }
                if (! Schema::hasColumn('payments', 'idempotency_key')) {
                    $table->string('idempotency_key', 120)->nullable()->after('transaction_code');
                }
                if (! Schema::hasColumn('payments', 'reversed_at')) {
                    $table->timestamp('reversed_at')->nullable()->after('status');
                }
                if (! Schema::hasColumn('payments', 'reversed_by')) {
                    $table->foreignId('reversed_by')->nullable()->after('reversed_at')->constrained('users')->nullOnDelete();
                }
                if (! Schema::hasColumn('payments', 'reversal_reason')) {
                    $table->string('reversal_reason')->nullable()->after('reversed_by');
                }
            });

            DB::table('payments')->whereNull('tenant_id')->orderBy('id')->eachById(function (object $payment): void {
                $tenantId = DB::table('invoices')->where('id', $payment->invoice_id)->value('tenant_id');
                if ($tenantId) {
                    DB::table('payments')->where('id', $payment->id)->update(['tenant_id' => $tenantId]);
                }
            });

            Schema::table('payments', function (Blueprint $table): void {
                $table->unique(['tenant_id', 'idempotency_key'], 'payments_tenant_idempotency_unique');
                $table->index(['invoice_id', 'status']);
            });
        }

        foreach (['financial_categories', 'cost_centers', 'payment_methods'] as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->foreignId('tenant_id')->nullable()->after('id')->constrained('tenants')->nullOnDelete();
                });
                DB::table($tableName)->whereNull('tenant_id')->update(['tenant_id' => DB::table('tenants')->where('status', 'active')->value('id')]);
            }
        }

        if (Schema::hasTable('cash_flows')) {
            Schema::table('cash_flows', function (Blueprint $table): void {
                $table->unique(['tenant_id', 'related_type', 'related_id', 'type'], 'cash_flows_related_unique');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table): void {
                $table->dropUnique('payments_tenant_idempotency_unique');
                $table->dropIndex(['invoice_id', 'status']);
                foreach (['reversed_by', 'tenant_id'] as $column) {
                    if (Schema::hasColumn('payments', $column)) {
                        $table->dropForeign([$column]);
                    }
                }
                foreach (['reversed_by', 'reversed_at', 'reversal_reason', 'idempotency_key', 'tenant_id'] as $column) {
                    if (Schema::hasColumn('payments', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table): void {
                foreach (['origin', 'competence'] as $column) {
                    if (Schema::hasColumn('invoices', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('cash_flows')) {
            Schema::table('cash_flows', function (Blueprint $table): void {
                $table->dropUnique('cash_flows_related_unique');
            });
        }
    }
};
