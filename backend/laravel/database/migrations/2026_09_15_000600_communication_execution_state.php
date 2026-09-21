<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $this->addColumns('generated_documents', function (Blueprint $table): void {
            $table->foreignId('tenant_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('mime_type')->default('application/pdf')->after('file_path');
        });
        $this->addColumns('email_logs', function (Blueprint $table): void {
            $table->foreignId('tenant_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('idempotency_key')->nullable()->unique();
        });
        $this->addColumns('whatsapp_messages', function (Blueprint $table): void {
            $table->foreignId('tenant_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('idempotency_key')->nullable()->unique();
        });
        $this->addColumns('reminder_logs', function (Blueprint $table): void {
            $table->foreignId('tenant_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('idempotency_key')->nullable()->unique();
            $table->timestamp('scheduled_at')->nullable();
        });
        $this->addColumns('automation_logs', function (Blueprint $table): void {
            $table->foreignId('tenant_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('idempotency_key')->nullable()->unique();
        });
    }

    private function addColumns(string $tableName, callable $callback): void
    {
        if (Schema::hasTable($tableName)) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName, $callback): void {
                $callback($table);
            });
        }
    }

    public function down(): void
    {
        foreach (['generated_documents' => ['tenant_id', 'mime_type'], 'email_logs' => ['tenant_id', 'idempotency_key'], 'whatsapp_messages' => ['tenant_id', 'idempotency_key'], 'reminder_logs' => ['tenant_id', 'idempotency_key', 'scheduled_at'], 'automation_logs' => ['tenant_id', 'idempotency_key']] as $tableName => $columns) {
            if (! Schema::hasTable($tableName)) continue;
            Schema::table($tableName, function (Blueprint $table) use ($columns): void {
                foreach ($columns as $column) {
                    if ($column === 'idempotency_key') $table->dropUnique($table->getTable().'_idempotency_key_unique');
                    if (Schema::hasColumn($table->getTable(), $column) && $column === 'tenant_id') $table->dropForeign([$column]);
                    if (Schema::hasColumn($table->getTable(), $column)) $table->dropColumn($column);
                }
            });
        }
    }
};
