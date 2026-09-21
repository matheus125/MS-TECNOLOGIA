<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('backup_logs')) Schema::table('backup_logs', function (Blueprint $table): void {
            $table->foreignId('tenant_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('checksum', 64)->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->timestamp('retention_until')->nullable();
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('backup_logs')) Schema::table('backup_logs', function (Blueprint $table): void { $table->dropForeign(['tenant_id']); $table->dropColumn(['tenant_id', 'checksum', 'validated_at', 'retention_until']); });
    }
};
