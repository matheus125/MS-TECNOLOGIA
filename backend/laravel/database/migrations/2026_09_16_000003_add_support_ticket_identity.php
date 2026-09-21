<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('support_tickets')) {
            Schema::table('support_tickets', function (Blueprint $table): void {
                if (! Schema::hasColumn('support_tickets', 'number')) {
                    $table->string('number')->nullable()->unique()->after('id');
                }
                if (! Schema::hasColumn('support_tickets', 'origin')) {
                    $table->string('origin')->default('portal')->index()->after('number');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('support_tickets')) {
            Schema::table('support_tickets', function (Blueprint $table): void {
                if (Schema::hasColumn('support_tickets', 'number')) $table->dropUnique(['number']);
                if (Schema::hasColumn('support_tickets', 'number')) $table->dropColumn('number');
                if (Schema::hasColumn('support_tickets', 'origin')) $table->dropColumn('origin');
            });
        }
    }
};
