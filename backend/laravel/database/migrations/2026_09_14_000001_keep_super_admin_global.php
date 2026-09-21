<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('role', 'super_admin')
            ->update(['tenant_id' => null]);
    }

    public function down(): void
    {
        // A super_admin remains global when this migration is rolled back.
    }
};
