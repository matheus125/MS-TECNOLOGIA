<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('privacy_requests')) Schema::table('privacy_requests', function (Blueprint $table): void {
            $table->foreignId('tenant_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->timestamp('identity_verified_at')->nullable();
            $table->timestamp('analysis_at')->nullable();
            $table->timestamp('execution_at')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('data_map')->nullable();
            $table->json('evidence')->nullable();
            $table->timestamp('retention_until')->nullable();
        });
        if (Schema::hasTable('user_consents')) Schema::table('user_consents', function (Blueprint $table): void {
            $table->foreignId('tenant_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('purpose')->nullable();
            $table->string('status')->default('accepted')->index();
        });
    }

    public function down(): void
    {
        foreach (['privacy_requests' => ['tenant_id', 'identity_verified_at', 'analysis_at', 'execution_at', 'validated_at', 'processed_by', 'data_map', 'evidence', 'retention_until'], 'user_consents' => ['tenant_id', 'purpose', 'status']] as $name => $columns) {
            if (! Schema::hasTable($name)) continue;
            Schema::table($name, function (Blueprint $table) use ($name, $columns): void {
                foreach ($columns as $column) {
                    if (in_array($column, ['tenant_id', 'processed_by'], true)) $table->dropForeign([$column]);
                    if (Schema::hasColumn($name, $column)) $table->dropColumn($column);
                }
            });
        }
    }
};
