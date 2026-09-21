<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createDocumentAndCommunicationTables();
        $this->createAutomationAndSupportTables();
        $this->createFinanceTables();
        $this->createHrTables();
        $this->extendExistingTables();
    }

    private function createDocumentAndCommunicationTables(): void
    {
        if (! Schema::hasTable('document_templates')) {
            Schema::create('document_templates', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('type')->index();
                $table->text('description')->nullable();
                $table->longText('content');
                $table->string('status')->default('active')->index();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('generated_documents')) {
            Schema::create('generated_documents', function (Blueprint $table): void {
                $table->id();
                $table->string('related_type')->index();
                $table->unsignedBigInteger('related_id')->index();
                $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
                $table->string('type')->index();
                $table->string('title');
                $table->string('file_path');
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('email_logs')) {
            Schema::create('email_logs', function (Blueprint $table): void {
                $table->id();
                $table->string('related_type')->nullable()->index();
                $table->unsignedBigInteger('related_id')->nullable()->index();
                $table->string('recipient_email')->index();
                $table->string('subject');
                $table->string('status')->default('pending')->index();
                $table->text('message')->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('reminder_logs')) {
            Schema::create('reminder_logs', function (Blueprint $table): void {
                $table->id();
                $table->string('related_type')->index();
                $table->unsignedBigInteger('related_id')->index();
                $table->string('recipient_email')->index();
                $table->string('type')->index();
                $table->string('status')->default('pending')->index();
                $table->timestamp('sent_at')->nullable();
                $table->text('message')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('client_messages')) {
            Schema::create('client_messages', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('client_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('subject');
                $table->text('message');
                $table->string('direction')->default('inbound')->index();
                $table->string('status')->default('unread')->index();
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('whatsapp_messages')) {
            Schema::create('whatsapp_messages', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('phone');
                $table->text('message');
                $table->string('type')->default('custom')->index();
                $table->string('status')->default('pending')->index();
                $table->string('provider')->nullable();
                $table->json('provider_response')->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->timestamps();
            });
        }
    }

    private function createAutomationAndSupportTables(): void
    {
        if (! Schema::hasTable('support_queues')) {
            Schema::create('support_queues', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('ticket_id')->constrained('support_tickets')->cascadeOnDelete();
                $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
                $table->string('priority')->default('medium')->index();
                $table->string('status')->default('waiting')->index();
                $table->unsignedInteger('position')->default(0)->index();
                $table->timestamp('entered_at')->nullable();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('finished_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('automation_rules')) {
            Schema::create('automation_rules', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('trigger')->index();
                $table->json('conditions')->nullable();
                $table->json('actions');
                $table->string('status')->default('active')->index();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('automation_logs')) {
            Schema::create('automation_logs', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('automation_rule_id')->nullable()->constrained('automation_rules')->nullOnDelete();
                $table->string('related_type')->nullable()->index();
                $table->unsignedBigInteger('related_id')->nullable()->index();
                $table->string('status')->default('success')->index();
                $table->text('message')->nullable();
                $table->timestamp('executed_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('service_ratings')) {
            Schema::create('service_ratings', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('client_id')->constrained()->cascadeOnDelete();
                $table->foreignId('ticket_id')->nullable()->constrained('support_tickets')->nullOnDelete();
                $table->foreignId('service_order_id')->nullable()->constrained('service_orders')->nullOnDelete();
                $table->unsignedTinyInteger('rating');
                $table->text('comment')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('employee_task_comments')) {
            Schema::create('employee_task_comments', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('task_id')->constrained('employee_tasks')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->text('comment');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('employee_task_attachments')) {
            Schema::create('employee_task_attachments', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('task_id')->constrained('employee_tasks')->cascadeOnDelete();
                $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('file_path');
                $table->string('file_name');
                $table->string('file_type')->nullable();
                $table->unsignedBigInteger('file_size')->default(0);
                $table->timestamps();
            });
        }
    }

    private function createFinanceTables(): void
    {
        if (! Schema::hasTable('cash_flows')) {
            Schema::create('cash_flows', function (Blueprint $table): void {
                $table->id();
                $table->string('type')->index();
                $table->foreignId('category_id')->nullable()->constrained('financial_categories')->nullOnDelete();
                $table->foreignId('cost_center_id')->nullable()->constrained('cost_centers')->nullOnDelete();
                $table->string('description');
                $table->decimal('amount', 12, 2);
                $table->date('flow_date')->index();
                $table->string('status')->default('pending')->index();
                $table->foreignId('payment_method_id')->nullable()->constrained('payment_methods')->nullOnDelete();
                $table->string('related_type')->nullable()->index();
                $table->unsignedBigInteger('related_id')->nullable()->index();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('expenses')) {
            Schema::create('expenses', function (Blueprint $table): void {
                $table->id();
                $table->string('supplier_name')->nullable()->index();
                $table->foreignId('category_id')->nullable()->constrained('financial_categories')->nullOnDelete();
                $table->foreignId('cost_center_id')->nullable()->constrained('cost_centers')->nullOnDelete();
                $table->string('description');
                $table->decimal('amount', 12, 2);
                $table->date('due_date')->index();
                $table->timestamp('paid_at')->nullable();
                $table->string('status')->default('pending')->index();
                $table->foreignId('payment_method_id')->nullable()->constrained('payment_methods')->nullOnDelete();
                $table->string('attachment_path')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('commissions')) {
            Schema::create('commissions', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
                $table->string('related_type')->nullable()->index();
                $table->unsignedBigInteger('related_id')->nullable()->index();
                $table->string('description');
                $table->decimal('base_value', 12, 2)->default(0);
                $table->decimal('percentage', 7, 2)->default(0);
                $table->decimal('commission_value', 12, 2)->default(0);
                $table->string('status')->default('pending')->index();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('goals')) {
            Schema::create('goals', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('type')->index();
                $table->string('title');
                $table->decimal('target_value', 12, 2);
                $table->decimal('current_value', 12, 2)->default(0);
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable()->index();
                $table->string('status')->default('active')->index();
                $table->timestamps();
            });
        }
    }

    private function createHrTables(): void
    {
        if (! Schema::hasTable('time_entries')) {
            Schema::create('time_entries', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
                $table->string('type')->index();
                $table->timestamp('entry_at')->index();
                $table->string('source')->default('web')->index();
                $table->string('ip_address')->nullable();
                $table->string('location')->nullable();
                $table->text('device_info')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('work_shifts')) {
            Schema::create('work_shifts', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->time('start_time');
                $table->time('end_time');
                $table->unsignedInteger('break_minutes')->default(0);
                $table->json('days_of_week')->nullable();
                $table->string('status')->default('active')->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('vacations')) {
            Schema::create('vacations', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
                $table->date('start_date');
                $table->date('end_date');
                $table->unsignedInteger('days')->default(0);
                $table->string('status')->default('requested')->index();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('employee_benefits')) {
            Schema::create('employee_benefits', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
                $table->string('type')->index();
                $table->string('description');
                $table->decimal('amount', 12, 2)->default(0);
                $table->string('status')->default('active')->index();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('payrolls')) {
            Schema::create('payrolls', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
                $table->date('reference_month')->index();
                $table->decimal('base_salary', 12, 2)->default(0);
                $table->decimal('benefits_total', 12, 2)->default(0);
                $table->decimal('discounts_total', 12, 2)->default(0);
                $table->decimal('overtime_total', 12, 2)->default(0);
                $table->decimal('net_salary', 12, 2)->default(0);
                $table->string('status')->default('draft')->index();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('employee_onboardings')) {
            Schema::create('employee_onboardings', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
                $table->json('checklist')->nullable();
                $table->string('status')->default('pending')->index();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('finished_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('employee_offboardings')) {
            Schema::create('employee_offboardings', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
                $table->string('reason')->nullable();
                $table->json('checklist')->nullable();
                $table->string('status')->default('pending')->index();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('finished_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('employee_documents')) {
            Schema::create('employee_documents', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('file_path')->nullable();
                $table->string('type')->default('other')->index();
                $table->date('expires_at')->nullable()->index();
                $table->timestamps();
            });
        }
    }

    private function extendExistingTables(): void
    {
        if (Schema::hasTable('recurring_services')) {
            Schema::table('recurring_services', function (Blueprint $table): void {
                if (! Schema::hasColumn('recurring_services', 'billing_frequency')) {
                    $table->string('billing_frequency')->default('monthly')->after('billing_day')->index();
                }
                if (! Schema::hasColumn('recurring_services', 'billing_start_date')) {
                    $table->date('billing_start_date')->nullable()->after('billing_frequency');
                }
                if (! Schema::hasColumn('recurring_services', 'billing_end_date')) {
                    $table->date('billing_end_date')->nullable()->after('billing_start_date');
                }
                if (! Schema::hasColumn('recurring_services', 'last_billed_at')) {
                    $table->timestamp('last_billed_at')->nullable()->after('next_billing_date');
                }
                if (! Schema::hasColumn('recurring_services', 'auto_generate_invoice')) {
                    $table->boolean('auto_generate_invoice')->default(true)->after('last_billed_at');
                }
            });
        }

        if (Schema::hasTable('cost_centers')) {
            Schema::table('cost_centers', function (Blueprint $table): void {
                if (! Schema::hasColumn('cost_centers', 'code')) {
                    $table->string('code')->nullable()->after('id')->index();
                }
                if (! Schema::hasColumn('cost_centers', 'parent_id')) {
                    $table->foreignId('parent_id')->nullable()->after('description')->constrained('cost_centers')->nullOnDelete();
                }
                if (! Schema::hasColumn('cost_centers', 'manager_id')) {
                    $table->foreignId('manager_id')->nullable()->after('parent_id')->constrained('users')->nullOnDelete();
                }
            });
        }
    }

    public function down(): void
    {
        foreach ([
            'employee_documents',
            'employee_offboardings',
            'employee_onboardings',
            'payrolls',
            'employee_benefits',
            'vacations',
            'work_shifts',
            'time_entries',
            'goals',
            'commissions',
            'expenses',
            'cash_flows',
            'employee_task_attachments',
            'employee_task_comments',
            'service_ratings',
            'automation_logs',
            'automation_rules',
            'support_queues',
            'whatsapp_messages',
            'client_messages',
            'reminder_logs',
            'email_logs',
            'generated_documents',
            'document_templates',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
