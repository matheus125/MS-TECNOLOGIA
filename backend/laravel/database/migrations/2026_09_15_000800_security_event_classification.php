<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('security_events')) Schema::table('security_events', function (Blueprint $table): void {
            $table->string('classification')->default('observed')->index();
            $table->timestamp('confirmed_at')->nullable();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('security_events')) Schema::table('security_events', function (Blueprint $table): void {
            $table->dropForeign(['confirmed_by']);
            $table->dropColumn(['classification', 'confirmed_at', 'confirmed_by']);
        });
    }
};
