<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('site_analytics_sessions', function (Blueprint $t) {
            $t->id();
            $t->uuid('client_session_id')->unique();
            $t->char('visitor_hash', 64);
            $t->dateTime('started_at')->index();
            $t->dateTime('last_activity_at')->index();
            $t->string('landing_page', 200);
            $t->string('exit_page', 200);
            $t->string('source', 120)->default('direct');
            foreach (['source', 'medium', 'campaign', 'content', 'term'] as $key) $t->string('utm_'.$key, 100)->nullable();
            $t->string('device_type', 10);
            $t->index(['source', 'started_at']);
            $t->index(['utm_campaign', 'started_at']);
            $t->index(['device_type', 'started_at']);
            $t->index(['visitor_hash', 'client_session_id', 'last_activity_at'], 'sa_session_lookup');
        });
        Schema::create('site_analytics_events', function (Blueprint $t) {
            $t->id();
            $t->uuid('event_uuid')->unique();
            $t->foreignId('session_id')->constrained('site_analytics_sessions')->cascadeOnDelete();
            $t->string('event_type', 24);
            $t->string('path', 200);
            $t->dateTime('occurred_at')->index();
            $t->string('service_slug', 80)->nullable();
            $t->string('cta_id', 80)->nullable();
            $t->string('search_term', 80)->nullable();
            $t->unsignedInteger('results_count')->nullable();
            $t->string('conversion_key', 80)->nullable()->unique();
            $t->index(['event_type', 'occurred_at'], 'sa_event_date');
            $t->index(['path', 'occurred_at'], 'sa_path_date');
            $t->index(['service_slug', 'occurred_at'], 'sa_service_date');
            $t->index(['session_id', 'occurred_at', 'id'], 'sa_journey');
        });
        Schema::create('site_analytics_daily_stats', function (Blueprint $t) {
            $t->date('date')->primary();
            $t->unsignedBigInteger('visitors');
            $t->unsignedBigInteger('sessions');
            $t->unsignedBigInteger('views');
            $t->unsignedBigInteger('conversions');
            $t->dateTime('aggregated_at');
        });
        foreach (['view', 'export', 'manage'] as $action) {
            $id = DB::table('permissions')->insertGetId(['name' => 'site_analytics.'.$action, 'module' => 'site_analytics', 'description' => 'Inteligência do Site: '.$action, 'created_at' => now(), 'updated_at' => now()]);
            foreach (['admin', 'super_admin'] as $role) DB::table('role_permissions')->insert(['role' => $role, 'permission_id' => $id, 'created_at' => now(), 'updated_at' => now()]);
        }
    }
    public function down(): void
    {
        $ids = DB::table('permissions')->where('module', 'site_analytics')->pluck('id');
        DB::table('user_permissions')->whereIn('permission_id', $ids)->delete();
        DB::table('role_permissions')->whereIn('permission_id', $ids)->delete();
        DB::table('permissions')->whereIn('id', $ids)->delete();
        Schema::dropIfExists('site_analytics_events');
        Schema::dropIfExists('site_analytics_sessions');
        Schema::dropIfExists('site_analytics_daily_stats');
    }
};
