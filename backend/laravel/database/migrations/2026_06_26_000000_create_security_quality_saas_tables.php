<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('user_sessions')) {
            Schema::create('user_sessions', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->unsignedBigInteger('token_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->string('device_name')->nullable();
                $table->timestamp('last_activity_at')->nullable();
                $table->timestamp('revoked_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('permissions')) {
            Schema::create('permissions', function (Blueprint $table): void {
                $table->id();
                $table->string('name')->unique();
                $table->string('module')->index();
                $table->string('description')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('role_permissions')) {
            Schema::create('role_permissions', function (Blueprint $table): void {
                $table->id();
                $table->string('role')->index();
                $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['role', 'permission_id']);
            });
        }

        if (! Schema::hasTable('user_permissions')) {
            Schema::create('user_permissions', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
                $table->boolean('allowed')->default(true);
                $table->timestamps();
                $table->unique(['user_id', 'permission_id']);
            });
        }

        if (! Schema::hasTable('privacy_requests')) {
            Schema::create('privacy_requests', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
                $table->string('type')->index();
                $table->string('status')->default('pending')->index();
                $table->text('description')->nullable();
                $table->timestamp('requested_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('user_consents')) {
            Schema::create('user_consents', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('type')->index();
                $table->string('version')->nullable();
                $table->timestamp('accepted_at')->nullable();
                $table->timestamp('revoked_at')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('security_events')) {
            Schema::create('security_events', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('type')->index();
                $table->string('severity')->default('low')->index();
                $table->string('ip_address', 45)->nullable()->index();
                $table->text('user_agent')->nullable();
                $table->text('description')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }

        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'blocked_at')) {
                $table->timestamp('blocked_at')->nullable()->after('status');
            }
            if (! Schema::hasColumn('users', 'blocked_reason')) {
                $table->text('blocked_reason')->nullable()->after('blocked_at');
            }
            if (! Schema::hasColumn('users', 'blocked_by')) {
                $table->foreignId('blocked_by')->nullable()->after('blocked_reason')->constrained('users')->nullOnDelete();
            }
        });

        if (! Schema::hasTable('maintenance_settings')) {
            Schema::create('maintenance_settings', function (Blueprint $table): void {
                $table->id();
                $table->boolean('enabled')->default(false);
                $table->text('message')->nullable();
                $table->json('allowed_ips')->nullable();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('ended_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('system_updates')) {
            Schema::create('system_updates', function (Blueprint $table): void {
                $table->id();
                $table->string('version')->index();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('status')->default('installed')->index();
                $table->timestamp('released_at')->nullable();
                $table->timestamp('installed_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('help_articles')) {
            Schema::create('help_articles', function (Blueprint $table): void {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('module')->nullable()->index();
                $table->longText('content');
                $table->string('role')->nullable()->index();
                $table->string('status')->default('published')->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('global_settings')) {
            Schema::create('global_settings', function (Blueprint $table): void {
                $table->id();
                $table->string('key')->unique();
                $table->longText('value')->nullable();
                $table->string('type')->default('string');
                $table->string('group')->nullable()->index();
                $table->string('description')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('plans')) {
            Schema::create('plans', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->decimal('price', 12, 2)->default(0);
                $table->string('billing_cycle')->default('monthly');
                $table->unsignedInteger('max_users')->nullable();
                $table->unsignedInteger('max_clients')->nullable();
                $table->unsignedInteger('max_storage_mb')->nullable();
                $table->unsignedInteger('max_tickets_per_month')->nullable();
                $table->json('features')->nullable();
                $table->string('status')->default('active')->index();
                $table->unsignedInteger('trial_days')->default(0);
                $table->boolean('allow_trial')->default(false);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('subscriptions')) {
            Schema::create('subscriptions', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
                $table->foreignId('plan_id')->constrained()->restrictOnDelete();
                $table->string('status')->default('trial')->index();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('ends_at')->nullable();
                $table->timestamp('trial_ends_at')->nullable();
                $table->timestamp('cancelled_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('saas_payments')) {
            Schema::create('saas_payments', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
                $table->foreignId('subscription_id')->nullable()->constrained()->nullOnDelete();
                $table->decimal('amount', 12, 2)->default(0);
                $table->date('due_date')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->string('status')->default('pending')->index();
                $table->string('payment_method')->nullable();
                $table->string('transaction_code')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('tenant_registrations')) {
            Schema::create('tenant_registrations', function (Blueprint $table): void {
                $table->id();
                $table->string('company_name');
                $table->string('trade_name')->nullable();
                $table->string('document')->nullable();
                $table->string('responsible_name');
                $table->string('responsible_email');
                $table->string('responsible_phone')->nullable();
                $table->foreignId('selected_plan_id')->nullable()->constrained('plans')->nullOnDelete();
                $table->string('status')->default('pending')->index();
                $table->string('token')->nullable()->unique();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('checkout_sessions')) {
            Schema::create('checkout_sessions', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_registration_id')->constrained()->cascadeOnDelete();
                $table->foreignId('plan_id')->constrained()->restrictOnDelete();
                $table->decimal('amount', 12, 2)->default(0);
                $table->string('status')->default('pending')->index();
                $table->string('payment_method')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }

        foreach (['stock_items', 'cash_flows', 'expenses'] as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->foreignId('tenant_id')->nullable()->after('id')->constrained()->nullOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['stock_items', 'cash_flows', 'expenses'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->dropConstrainedForeignId('tenant_id');
                });
            }
        }

        Schema::table('users', function (Blueprint $table): void {
            foreach (['blocked_by', 'blocked_reason', 'blocked_at'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $column === 'blocked_by'
                        ? $table->dropConstrainedForeignId($column)
                        : $table->dropColumn($column);
                }
            }
        });

        Schema::dropIfExists('checkout_sessions');
        Schema::dropIfExists('tenant_registrations');
        Schema::dropIfExists('saas_payments');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('global_settings');
        Schema::dropIfExists('help_articles');
        Schema::dropIfExists('system_updates');
        Schema::dropIfExists('maintenance_settings');
        Schema::dropIfExists('security_events');
        Schema::dropIfExists('user_consents');
        Schema::dropIfExists('privacy_requests');
        Schema::dropIfExists('user_permissions');
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('user_sessions');
    }
};
