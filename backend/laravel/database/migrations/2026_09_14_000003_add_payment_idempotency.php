<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasColumn('payments', 'idempotency_key')) {
            Schema::table('payments', function (Blueprint $table): void {
                $table->string('idempotency_key', 120)->nullable()->unique()->after('transaction_code');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('payments', 'idempotency_key')) {
            Schema::table('payments', fn (Blueprint $table) => $table->dropUnique(['idempotency_key']));
            Schema::table('payments', fn (Blueprint $table) => $table->dropColumn('idempotency_key'));
        }
    }
};
