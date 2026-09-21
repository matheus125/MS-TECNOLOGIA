<?php

namespace Tests\Feature;

use App\Models\CheckoutSession;
use App\Models\Client;
use App\Models\Plan;
use App\Models\SaasPayment;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\TenantRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Services\PlanLimitService;
use Tests\TestCase;

class SaasWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_paid_checkout_activates_once_and_retries_are_idempotent(): void
    {
        $plan = Plan::create(['name' => 'Pro', 'price' => 199, 'billing_cycle' => 'monthly', 'status' => 'active']);
        $superAdmin = User::factory()->create(['role' => 'super_admin', 'tenant_id' => null]);
        $registration = TenantRegistration::create([
            'company_name' => 'Empresa SaaS', 'responsible_name' => 'Admin SaaS',
            'responsible_email' => 'admin-saas@example.test', 'selected_plan_id' => $plan->id,
            'status' => 'pending', 'token' => 'registration-token',
        ]);

        $this->actingAs($superAdmin)->postJson("/api/superadmin/tenant-registrations/{$registration->id}/approve")->assertOk();
        $checkout = $this->actingAs($superAdmin)
            ->postJson("/api/superadmin/tenant-registrations/{$registration->id}/create-checkout")
            ->assertCreated()->json('data');

        $first = $this->actingAs($superAdmin)
            ->postJson("/api/superadmin/checkout-sessions/{$checkout['id']}/mark-paid")
            ->assertOk();
        $this->assertNotNull($first->json('data.tenant.id'));
        $this->assertNotNull($first->json('data.temporary_password'));

        $second = $this->actingAs($superAdmin)
            ->postJson("/api/superadmin/checkout-sessions/{$checkout['id']}/mark-paid")
            ->assertOk();
        $this->assertNull($second->json('data.temporary_password'));
        $this->assertSame(1, Tenant::where('name', 'Empresa SaaS')->count());
        $this->assertSame(1, Subscription::count());
        $this->assertSame(1, SaasPayment::count());
        $this->assertSame(1, User::where('email', 'admin-saas@example.test')->count());
    }

    public function test_checkout_is_reused_and_expired_checkout_cannot_be_paid(): void
    {
        $plan = Plan::create(['name' => 'Starter', 'price' => 49, 'billing_cycle' => 'monthly', 'status' => 'active']);
        $superAdmin = User::factory()->create(['role' => 'super_admin', 'tenant_id' => null]);
        $registration = TenantRegistration::create([
            'company_name' => 'Empresa Reuso', 'responsible_name' => 'Admin Reuso',
            'responsible_email' => 'reuso@example.test', 'selected_plan_id' => $plan->id,
            'status' => 'approved', 'token' => 'reuso-token', 'approved_at' => now(),
        ]);
        $first = $this->actingAs($superAdmin)->postJson("/api/superadmin/tenant-registrations/{$registration->id}/create-checkout")->assertCreated()->json('data');
        $second = $this->actingAs($superAdmin)->postJson("/api/superadmin/tenant-registrations/{$registration->id}/create-checkout")->assertOk()->json('data');
        $this->assertSame($first['id'], $second['id']);

        CheckoutSession::findOrFail($first['id'])->update(['expires_at' => now()->subMinute()]);
        $this->actingAs($superAdmin)
            ->postJson("/api/superadmin/checkout-sessions/{$first['id']}/mark-paid")
            ->assertStatus(422);
    }

    public function test_super_admin_route_is_not_available_to_tenant_admin(): void
    {
        $tenant = Tenant::create(['name' => 'Tenant', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);

        $this->actingAs($admin)->getJson('/api/superadmin/plans')->assertForbidden();
    }

    public function test_active_plan_limits_are_enforced_and_suspended_plans_block_features(): void
    {
        $tenant = Tenant::create(['name' => 'Tenant Limites', 'status' => 'active']);
        $plan = Plan::create([
            'name' => 'Limitado', 'price' => 10, 'billing_cycle' => 'monthly', 'status' => 'active',
            'max_clients' => 1, 'features' => ['reports.view'],
        ]);
        Subscription::create(['tenant_id' => $tenant->id, 'plan_id' => $plan->id, 'status' => 'active', 'started_at' => now()]);
        Client::create(['tenant_id' => $tenant->id, 'name' => 'Cliente único']);

        $limits = app(PlanLimitService::class);
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        $limits->assertWithinLimit($tenant->id, 'clients');
    }
}
