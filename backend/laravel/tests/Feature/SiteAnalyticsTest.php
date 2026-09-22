<?php
namespace Tests\Feature;

use App\Jobs\AggregateSiteAnalyticsJob;
use App\Jobs\PruneSiteAnalyticsJob;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class SiteAnalyticsTest extends TestCase
{
    use RefreshDatabase;
    private array $identity;
    protected function setUp(): void
    {
        parent::setUp();
        config(['site_analytics.enabled' => true]); Cache::flush();
        $this->identity = ['visitor_id' => (string) Str::uuid(), 'session_id' => (string) Str::uuid()];
    }
    private function event(array $extra = []): array
    {
        return [...$this->identity, 'event_uuid' => (string) Str::uuid(), 'event_type' => 'page_view', 'path' => '/', 'consent' => true, 'device_type' => 'desktop', 'occurred_at' => now()->toIso8601String(), ...$extra];
    }
    private function emit(array $extra = []): void { $this->postJson('/api/public/analytics/events', $this->event($extra))->assertStatus(202); }
    private function admin(): User
    {
        $tenant = Tenant::create(['name' => 'MS', 'status' => 'active']);
        config(['site_analytics.internal_tenant_id' => $tenant->id]);
        return User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
    }
    private function url(string $endpoint = 'report'): string { return '/api/admin/site-analytics/'.$endpoint.'?from='.today()->toDateString().'&to='.today()->toDateString(); }
    public function test_public_intake_is_idempotent_and_does_not_persist_personal_payload(): void
    {
        $event = $this->event(['email' => 'secret@example.com', 'authorization' => 'secret']);
        $this->postJson('/api/public/analytics/events', $event)->assertStatus(202);
        $this->postJson('/api/public/analytics/events', $event)->assertStatus(202);
        $this->assertDatabaseCount('site_analytics_events', 1); $this->assertDatabaseCount('site_analytics_sessions', 1);
        $data = json_encode([DB::table('site_analytics_events')->first(), DB::table('site_analytics_sessions')->first()]);
        $this->assertStringNotContainsString('secret', $data); $this->assertStringNotContainsString($event['visitor_id'], $data);
    }
    public function test_rejects_unknown_events_browser_conversions_and_bad_fields(): void
    {
        foreach (['anything', 'contact_submit', 'quote_submit', 'support_submit', 'conversion'] as $type) $this->postJson('/api/public/analytics/events', $this->event(['event_type' => $type]))->assertUnprocessable();
        $this->postJson('/api/public/analytics/events', $this->event(['visitor_id' => 'bad']))->assertUnprocessable();
        $this->postJson('/api/public/analytics/events', $this->event(['device_type' => 'fingerprint']))->assertUnprocessable();
        $this->assertDatabaseCount('site_analytics_events', 0);
    }
    public function test_giant_payload_and_rate_limit(): void
    {
        $this->postJson('/api/public/analytics/events', $this->event(['extra' => str_repeat('a', 5000)]))->assertStatus(413);
    }
    public function test_rate_limit(): void
    {
        config(['site_analytics.rate_limit' => 2]); $this->emit(); $this->emit();
        $this->postJson('/api/public/analytics/events', $this->event())->assertTooManyRequests();
    }
    public function test_consent_disabled_collection_and_obvious_bots(): void
    {
        $this->postJson('/api/public/analytics/events', $this->event(['consent' => false]))->assertUnprocessable();
        $this->withHeader('User-Agent', 'Googlebot')->postJson('/api/public/analytics/events', $this->event())->assertNoContent();
        config(['site_analytics.enabled' => false]);
        $this->postJson('/api/public/analytics/events', $this->event())->assertNoContent();
        $this->assertDatabaseCount('site_analytics_events', 0);
    }
    public function test_urls_referrers_utm_and_sensitive_searches_are_sanitized(): void
    {
        $this->emit(['path' => '/contato.html?email=private@example.com&token=secret#secret', 'referrer' => 'https://www.google.com/search?q=private@example.com', 'utm_campaign' => 'lancamento', 'utm_source' => 'newsletter', 'utm_term' => 'private@example.com']);
        $s = DB::table('site_analytics_sessions')->first();
        $this->assertSame('/contato.html', $s->landing_page); $this->assertSame('campaign', $s->source); $this->assertSame('lancamento', $s->utm_campaign); $this->assertNull($s->utm_term);
        foreach (['meu email private@example.com', '123.456.789-00', 'password=abc', '11999998888'] as $term) $this->postJson('/api/public/analytics/events', $this->event(['event_type' => 'search', 'search_term' => $term, 'results_count' => 0]))->assertNoContent();
        $this->emit(['path' => '/private@example.com/token']);
        $this->assertDatabaseHas('site_analytics_events', ['path' => '/other']); $this->assertDatabaseCount('site_analytics_events', 2);
    }
    public function test_session_timeout_and_visitor_binding_are_enforced(): void
    {
        $this->emit();
        $this->postJson('/api/public/analytics/events', $this->event(['visitor_id' => (string) Str::uuid()]))->assertUnprocessable();
        $this->travel(31)->minutes();
        $this->postJson('/api/public/analytics/events', $this->event())->assertUnprocessable();
        $this->identity['session_id'] = (string) Str::uuid(); $this->emit();
        $this->assertDatabaseCount('site_analytics_sessions', 2);
    }
    public function test_conversions_require_successful_backend_form_and_existing_consented_session(): void
    {
        $this->emit(['utm_campaign' => 'launch']);
        $context = [...$this->identity, 'consent' => true, 'path' => '/'];
        $this->postJson('/api/public/quote-request', ['name' => 'Ana', 'email' => 'ana@example.com', 'message' => 'Orçamento', 'analytics' => json_encode($context)])->assertCreated();
        $this->assertDatabaseHas('site_analytics_events', ['event_type' => 'quote_submit']);
        $this->postJson('/api/public/contact', ['analytics' => $context])->assertUnprocessable();
        $this->postJson('/api/public/contact', ['name' => 'Bia', 'email' => 'bia@example.com', 'message' => 'Contato'])->assertCreated();
        $this->assertDatabaseMissing('site_analytics_events', ['event_type' => 'contact_submit']);
        $this->postJson('/api/public/support-request', ['name' => 'Ana', 'email' => 'ana@example.com', 'subject' => 'Suporte', 'message' => 'Ajuda', 'analytics' => $context])->assertCreated();
        $this->assertDatabaseHas('site_analytics_events', ['event_type' => 'support_submit']); $this->assertDatabaseCount('site_analytics_events', 3);
    }
    public function test_bad_attribution_never_breaks_a_valid_form(): void
    {
        $this->postJson('/api/public/contact', ['name' => 'Ana', 'email' => 'ana@example.com', 'message' => 'Contato', 'analytics' => '{broken'])->assertCreated();
        $this->assertDatabaseCount('site_analytics_events', 0);
    }
    public function test_only_authorized_ms_admins_or_superadmins_can_access_global_reports(): void
    {
        $this->getJson($this->url())->assertUnauthorized();
        $admin = $this->admin(); $this->actingAs($admin)->getJson($this->url())->assertOk();
        foreach (['cliente', 'funcionario', 'comercial', 'suporte', 'rh', 'financeiro', 'compliance'] as $role) {
            $user = User::factory()->create(['role' => $role, 'tenant_id' => $admin->tenant_id]);
            $this->actingAs($user)->getJson($this->url())->assertForbidden();
            $this->getJson($this->url('export'))->assertForbidden(); $this->getJson($this->url('history'))->assertForbidden();
        }
        $external = Tenant::create(['name' => 'Cliente SaaS', 'status' => 'active']);
        $user = User::factory()->create(['role' => 'admin', 'tenant_id' => $external->id]);
        $this->actingAs($user)->getJson($this->url())->assertForbidden();
        $super = User::factory()->create(['role' => 'super_admin']); $this->actingAs($super)->getJson($this->url())->assertOk();
    }
    public function test_permission_revocation_overrides_admin_and_export_requires_own_permission(): void
    {
        $admin = $this->admin();
        $id = DB::table('permissions')->where('name', 'site_analytics.export')->value('id');
        DB::table('user_permissions')->insert(['user_id' => $admin->id, 'permission_id' => $id, 'allowed' => false]);
        $this->actingAs($admin)->getJson($this->url())->assertOk(); $this->getJson($this->url('export'))->assertForbidden();
        $id = DB::table('permissions')->where('name', 'site_analytics.view')->value('id');
        DB::table('user_permissions')->insert(['user_id' => $admin->id, 'permission_id' => $id, 'allowed' => false]);
        $this->getJson($this->url())->assertForbidden();
        $permissions = $this->getJson('/api/auth/me')->assertOk()->json('user.permissions');
        $this->assertNotContains('site_analytics.view', $permissions);
    }
    public function test_real_metrics_filters_funnel_and_journeys(): void
    {
        $this->emit(['utm_campaign' => 'launch', 'utm_source' => 'mail']);
        $this->emit(['event_type' => 'service_view', 'service_slug' => 'consultoria']);
        $this->emit(['event_type' => 'cta_click', 'cta_id' => 'site_quote_1']); $this->emit(['event_type' => 'quote_start']);
        $this->emit(['event_type' => 'search', 'search_term' => 'backup', 'results_count' => 0]);
        $this->postJson('/api/public/quote-request', ['name' => 'Ana', 'email' => 'ana@example.com', 'message' => 'Orçamento', 'analytics' => [...$this->identity, 'consent' => true, 'path' => '/']])->assertCreated();
        $this->identity = ['visitor_id' => (string) Str::uuid(), 'session_id' => (string) Str::uuid()];
        $this->emit(['device_type' => 'mobile', 'path' => '/planos.html']);
        $r = $this->actingAs($this->admin())->getJson($this->url())->assertOk();
        $r->assertJsonPath('data.overview.visitors', 2)->assertJsonPath('data.overview.sessions', 2)->assertJsonPath('data.overview.views', 2)->assertJsonPath('data.overview.conversions', 1)->assertJsonPath('data.overview.conversion_rate', 50);
        $r->assertJsonPath('data.conversion_journeys.0.sessions', 1)->assertJsonPath('data.funnel.3.sessions', 1)->assertJsonPath('data.ctas.0.assisted_sessions', 1)->assertJsonPath('data.searches.0.no_results', 1)->assertJsonPath('data.searches.0.assisted_sessions', 1);
        $this->getJson($this->url().'&device_type=mobile')->assertOk()->assertJsonPath('data.overview.sessions', 1)->assertJsonPath('data.overview.conversions', 0);
        $this->getJson($this->url().'&utm_campaign=launch')->assertOk()->assertJsonPath('data.overview.conversions', 1);
        $this->getJson($this->url().'&device_type=bad')->assertUnprocessable();
        $this->getJson($this->url().'&path=/planos.html')->assertOk()->assertJsonPath('data.overview.views', 1);
    }
    public function test_funnel_does_not_count_out_of_order_events_and_empty_rates_are_null(): void
    {
        $this->emit(['event_type' => 'quote_start']); $this->emit(['event_type' => 'cta_click', 'cta_id' => 'site_quote_1']);
        $this->emit(['event_type' => 'service_view', 'service_slug' => 'consultoria']);
        $this->actingAs($this->admin())->getJson($this->url())->assertOk()->assertJsonPath('data.funnel.1.sessions', 0)->assertJsonPath('data.funnel.2.rate', null)->assertJsonPath('data.change.sessions', null);
    }
    public function test_export_contains_only_aggregated_columns_and_is_audited(): void
    {
        $this->emit(); $r = $this->actingAs($this->admin())->get($this->url('export'))->assertOk();
        $csv = $r->streamedContent(); $this->assertStringContainsString('pagina;visualizacoes;sessoes', $csv);
        $this->assertStringNotContainsString($this->identity['session_id'], $csv); $this->assertDatabaseHas('audit_logs', ['module' => 'site_analytics', 'action' => 'export']);
    }
    public function test_distinct_visitors_are_not_summed_across_days_and_comparison_has_valid_denominator(): void
    {
        $this->travel(-1)->days(); $this->emit(); $yesterday = today()->toDateString();
        $this->travelBack(); $this->identity['session_id'] = (string) Str::uuid(); $this->emit();
        $this->actingAs($this->admin())->getJson('/api/admin/site-analytics/report?from='.$yesterday.'&to='.today()->toDateString())
            ->assertOk()->assertJsonPath('data.overview.visitors', 1)->assertJsonPath('data.overview.sessions', 2);
        $this->getJson($this->url())->assertOk()->assertJsonPath('data.change.sessions', 0);
    }
    public function test_contact_attribution_requires_consent_and_conversion_reference_is_unique(): void
    {
        $this->emit();
        $context = [...$this->identity, 'consent' => true, 'path' => '/contato.html?email=secret@example.com'];
        $this->postJson('/api/public/contact', ['name' => 'Ana', 'email' => 'ana@example.com', 'message' => 'Contato', 'analytics' => $context])->assertCreated();
        $this->assertDatabaseHas('site_analytics_events', ['event_type' => 'contact_submit', 'path' => '/contato.html']);
        $id = DB::table('leads')->where('email', 'ana@example.com')->value('id');
        $request = \Illuminate\Http\Request::create('/', 'POST', ['analytics' => $context]);
        app(\App\Services\SiteAnalytics\Collector::class)->conversion($request, 'contact_submit', $id);
        $this->assertSame(1, DB::table('site_analytics_events')->where('event_type', 'contact_submit')->count());
        $context['consent'] = false;
        $this->postJson('/api/public/contact', ['name' => 'Bia', 'email' => 'bia@example.com', 'message' => 'Contato', 'analytics' => $context])->assertCreated();
        $this->assertSame(1, DB::table('site_analytics_events')->where('event_type', 'contact_submit')->count());
    }
    public function test_no_internal_tenant_setting_allows_admin_but_inactive_users_are_denied(): void
    {
        $admin = $this->admin(); config(['site_analytics.internal_tenant_id' => null]);
        $this->actingAs($admin)->getJson($this->url())->assertOk();
        config(['site_analytics.internal_tenant_id' => $admin->tenant_id]);
        $admin->update(['status' => 'inactive']);
        $this->getJson($this->url())->assertForbidden();
    }
    public function test_retention_preserves_daily_aggregates_without_identifiers(): void
    {
        $this->travel(-95)->days(); $this->emit(); $date = today()->toDateString(); $this->travelBack();
        app()->call([new PruneSiteAnalyticsJob, 'handle']);
        $this->assertDatabaseCount('site_analytics_events', 0); $this->assertDatabaseCount('site_analytics_sessions', 0);
        $this->assertDatabaseHas('site_analytics_daily_stats', ['date' => $date, 'views' => 1, 'visitors' => 1]);
        app()->call([new AggregateSiteAnalyticsJob, 'handle']);
        $this->assertDatabaseHas('site_analytics_daily_stats', ['date' => $date, 'views' => 1]);
        $this->actingAs($this->admin())->getJson('/api/admin/site-analytics/report?from='.$date.'&to='.$date)->assertUnprocessable();
        $this->travel(401)->days(); app()->call([new PruneSiteAnalyticsJob, 'handle']); $this->assertDatabaseCount('site_analytics_daily_stats', 0);
    }
}
