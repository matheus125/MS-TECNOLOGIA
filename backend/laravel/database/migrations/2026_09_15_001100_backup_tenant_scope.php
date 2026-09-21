<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { if (Schema::hasTable('backup_logs') && ! Schema::hasColumn('backup_logs', 'tenant_id')) Schema::table('backup_logs', fn (Blueprint $table) => $table->foreignId('tenant_id')->nullable()->after('id')->constrained()->nullOnDelete()); }
    public function down(): void { if (Schema::hasTable('backup_logs') && Schema::hasColumn('backup_logs', 'tenant_id')) Schema::table('backup_logs', function (Blueprint $table): void { $table->dropForeign(['tenant_id']); $table->dropColumn('tenant_id'); }); }
};
