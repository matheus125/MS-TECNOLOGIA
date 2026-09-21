<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tenants')) {
            Schema::create('tenants', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('document')->nullable();
                $table->string('domain')->nullable()->index();
                $table->string('status')->default('active')->index();
                $table->timestamps();
            });
        }

        foreach (['users', 'clients', 'employees', 'support_tickets', 'invoices', 'contracts', 'documents', 'services_projects'] as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->foreignId('tenant_id')->nullable()->after('id')->constrained('tenants')->nullOnDelete();
                });
            }
        }

        if (! Schema::hasTable('support_slas')) {
            Schema::create('support_slas', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('priority')->index();
                $table->unsignedInteger('response_time_minutes');
                $table->unsignedInteger('resolution_time_minutes');
                $table->string('status')->default('active')->index();
                $table->timestamps();
            });
        }

        Schema::table('support_tickets', function (Blueprint $table): void {
            if (! Schema::hasColumn('support_tickets', 'sla_id')) {
                $table->foreignId('sla_id')->nullable()->after('category')->constrained('support_slas')->nullOnDelete();
            }
            if (! Schema::hasColumn('support_tickets', 'first_response_at')) {
                $table->timestamp('first_response_at')->nullable()->after('sla_id');
            }
            if (! Schema::hasColumn('support_tickets', 'due_response_at')) {
                $table->timestamp('due_response_at')->nullable()->after('first_response_at')->index();
            }
            if (! Schema::hasColumn('support_tickets', 'due_resolution_at')) {
                $table->timestamp('due_resolution_at')->nullable()->after('due_response_at')->index();
            }
            if (! Schema::hasColumn('support_tickets', 'sla_status')) {
                $table->string('sla_status')->default('on_time')->after('due_resolution_at')->index();
            }
        });

        if (! Schema::hasTable('knowledge_base_articles')) {
            Schema::create('knowledge_base_articles', function (Blueprint $table): void {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->longText('content');
                $table->string('category')->nullable()->index();
                $table->string('visibility')->default('internal')->index();
                $table->string('status')->default('draft')->index();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('knowledge_article_support_ticket')) {
            Schema::create('knowledge_article_support_ticket', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('knowledge_base_article_id');
                $table->unsignedBigInteger('support_ticket_id');
                $table->timestamps();
                $table->unique(['knowledge_base_article_id', 'support_ticket_id'], 'kb_ticket_unique');
                $table->foreign('knowledge_base_article_id', 'kb_ticket_article_fk')->references('id')->on('knowledge_base_articles')->cascadeOnDelete();
                $table->foreign('support_ticket_id', 'kb_ticket_ticket_fk')->references('id')->on('support_tickets')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('proposals')) {
            Schema::create('proposals', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
                $table->foreignId('client_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('proposal_number')->unique();
                $table->decimal('value', 12, 2)->nullable();
                $table->date('valid_until')->nullable()->index();
                $table->string('status')->default('draft')->index();
                $table->string('file_path')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->timestamp('rejected_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('client_pipeline')) {
            Schema::create('client_pipeline', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('client_id')->constrained()->cascadeOnDelete();
                $table->string('stage')->default('lead')->index();
                $table->string('source')->nullable()->index();
                $table->decimal('estimated_value', 12, 2)->nullable();
                $table->date('expected_close_date')->nullable();
                $table->foreignId('responsible_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->text('notes')->nullable();
                $table->string('status')->default('open')->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('client_activities')) {
            Schema::create('client_activities', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('client_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('type')->index();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('related_type')->nullable()->index();
                $table->unsignedBigInteger('related_id')->nullable()->index();
                $table->timestamp('created_at')->nullable();
            });
        }

        if (! Schema::hasTable('internal_notes')) {
            Schema::create('internal_notes', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('related_type')->index();
                $table->unsignedBigInteger('related_id')->index();
                $table->text('note');
                $table->timestamps();
            });
        }

        Schema::table('audit_logs', function (Blueprint $table): void {
            if (! Schema::hasColumn('audit_logs', 'old_values')) {
                $table->json('old_values')->nullable()->after('description');
            }
            if (! Schema::hasColumn('audit_logs', 'new_values')) {
                $table->json('new_values')->nullable()->after('old_values');
            }
            if (! Schema::hasColumn('audit_logs', 'related_type')) {
                $table->string('related_type')->nullable()->after('new_values')->index();
            }
            if (! Schema::hasColumn('audit_logs', 'related_id')) {
                $table->unsignedBigInteger('related_id')->nullable()->after('related_type')->index();
            }
            if (! Schema::hasColumn('audit_logs', 'severity')) {
                $table->string('severity')->default('info')->after('related_id')->index();
            }
        });

        foreach (['financial_categories', 'cost_centers', 'payment_methods'] as $tableName) {
            if (! Schema::hasTable($tableName)) {
                Schema::create($tableName, function (Blueprint $table): void {
                    $table->id();
                    $table->string('name');
                    $table->text('description')->nullable();
                    $table->string('status')->default('active')->index();
                    $table->timestamps();
                });
            }
        }

        Schema::table('invoices', function (Blueprint $table): void {
            if (! Schema::hasColumn('invoices', 'financial_category_id')) {
                $table->foreignId('financial_category_id')->nullable()->constrained('financial_categories')->nullOnDelete();
            }
            if (! Schema::hasColumn('invoices', 'cost_center_id')) {
                $table->foreignId('cost_center_id')->nullable()->constrained('cost_centers')->nullOnDelete();
            }
            if (! Schema::hasColumn('invoices', 'payment_method_id')) {
                $table->foreignId('payment_method_id')->nullable()->constrained('payment_methods')->nullOnDelete();
            }
        });

        Schema::table('payments', function (Blueprint $table): void {
            if (! Schema::hasColumn('payments', 'payment_method_id')) {
                $table->foreignId('payment_method_id')->nullable()->constrained('payment_methods')->nullOnDelete();
            }
            if (! Schema::hasColumn('payments', 'financial_category_id')) {
                $table->foreignId('financial_category_id')->nullable()->constrained('financial_categories')->nullOnDelete();
            }
            if (! Schema::hasColumn('payments', 'cost_center_id')) {
                $table->foreignId('cost_center_id')->nullable()->constrained('cost_centers')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internal_notes');
        Schema::dropIfExists('client_activities');
        Schema::dropIfExists('client_pipeline');
        Schema::dropIfExists('proposals');
        Schema::dropIfExists('knowledge_article_support_ticket');
        Schema::dropIfExists('knowledge_base_articles');
        Schema::dropIfExists('support_slas');
        Schema::dropIfExists('payment_methods');
        Schema::dropIfExists('cost_centers');
        Schema::dropIfExists('financial_categories');
        Schema::dropIfExists('tenants');
    }
};
