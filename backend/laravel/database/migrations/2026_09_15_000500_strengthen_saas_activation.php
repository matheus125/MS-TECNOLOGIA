<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tenant_registrations')) {
            Schema::table('tenant_registrations', function (Blueprint $table): void {
                if (! Schema::hasColumn('tenant_registrations', 'activated_tenant_id')) {
                    $table->foreignId('activated_tenant_id')->nullable()->after('approved_at')->constrained('tenants')->nullOnDelete();
                }
                if (! Schema::hasColumn('tenant_registrations', 'activated_admin_id')) {
                    $table->foreignId('activated_admin_id')->nullable()->after('activated_tenant_id')->constrained('users')->nullOnDelete();
                }
                if (! Schema::hasColumn('tenant_registrations', 'activated_at')) {
                    $table->timestamp('activated_at')->nullable()->after('activated_admin_id');
                }
            });
        }

        if (Schema::hasTable('checkout_sessions')) {
            Schema::table('checkout_sessions', function (Blueprint $table): void {
                if (! Schema::hasColumn('checkout_sessions', 'idempotency_key')) {
                    $table->string('idempotency_key', 120)->nullable()->after('status');
                }
                if (! Schema::hasColumn('checkout_sessions', 'saas_payment_id')) {
                    $table->foreignId('saas_payment_id')->nullable()->after('idempotency_key')->constrained('saas_payments')->nullOnDelete();
                }
            });
            Schema::table('checkout_sessions', function (Blueprint $table): void {
                $table->unique('idempotency_key', 'checkout_sessions_idempotency_unique');
            });
        }

        if (Schema::hasTable('saas_payments')) {
            Schema::table('saas_payments', function (Blueprint $table): void {
                if (! Schema::hasColumn('saas_payments', 'checkout_session_id')) {
                    $table->foreignId('checkout_session_id')->nullable()->after('subscription_id')->constrained('checkout_sessions')->nullOnDelete();
                }
                if (! Schema::hasColumn('saas_payments', 'idempotency_key')) {
                    $table->string('idempotency_key', 120)->nullable()->after('transaction_code');
                }
            });
            Schema::table('saas_payments', function (Blueprint $table): void {
                $table->unique('idempotency_key', 'saas_payments_idempotency_unique');
            });
        }

        if (Schema::hasTable('subscriptions') && ! Schema::hasColumn('subscriptions', 'renewal_at')) {
            Schema::table('subscriptions', function (Blueprint $table): void {
                $table->date('renewal_at')->nullable()->after('ends_at')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('subscriptions') && Schema::hasColumn('subscriptions', 'renewal_at')) {
            Schema::table('subscriptions', fn (Blueprint $table) => $table->dropColumn('renewal_at'));
        }
        if (Schema::hasTable('saas_payments')) {
            Schema::table('saas_payments', function (Blueprint $table): void {
                $table->dropUnique('saas_payments_idempotency_unique');
                foreach (['checkout_session_id'] as $column) $table->dropForeign([$column]);
                foreach (['checkout_session_id', 'idempotency_key'] as $column) if (Schema::hasColumn('saas_payments', $column)) $table->dropColumn($column);
            });
        }
        if (Schema::hasTable('checkout_sessions')) {
            Schema::table('checkout_sessions', function (Blueprint $table): void {
                $table->dropUnique('checkout_sessions_idempotency_unique');
                if (Schema::hasColumn('checkout_sessions', 'saas_payment_id')) $table->dropForeign(['saas_payment_id']);
                foreach (['saas_payment_id', 'idempotency_key'] as $column) if (Schema::hasColumn('checkout_sessions', $column)) $table->dropColumn($column);
            });
        }
        if (Schema::hasTable('tenant_registrations')) {
            Schema::table('tenant_registrations', function (Blueprint $table): void {
                foreach (['activated_tenant_id', 'activated_admin_id'] as $column) if (Schema::hasColumn('tenant_registrations', $column)) $table->dropForeign([$column]);
                foreach (['activated_tenant_id', 'activated_admin_id', 'activated_at'] as $column) if (Schema::hasColumn('tenant_registrations', $column)) $table->dropColumn($column);
            });
        }
    }
};
