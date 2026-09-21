<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Lead;
use App\Models\Quote;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_user_only_sees_records_from_their_tenant(): void
    {
        $tenantA = Tenant::create(['name' => 'Empresa A', 'status' => 'active']);
        $tenantB = Tenant::create(['name' => 'Empresa B', 'status' => 'active']);
        $userA = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenantA->id]);

        Client::create(['tenant_id' => $tenantA->id, 'name' => 'Cliente A']);
        Client::create(['tenant_id' => $tenantB->id, 'name' => 'Cliente B']);

        $response = $this->actingAs($userA)->getJson('/api/clients');

        $response->assertOk();
        $this->assertSame(['Cliente A'], collect($response->json('data.data'))->pluck('name')->all());
    }

    public function test_super_admin_is_global_across_tenants(): void
    {
        $tenantA = Tenant::create(['name' => 'Empresa A', 'status' => 'active']);
        $tenantB = Tenant::create(['name' => 'Empresa B', 'status' => 'active']);
        $superAdmin = User::factory()->create(['role' => 'super_admin', 'tenant_id' => null]);

        Client::create(['tenant_id' => $tenantA->id, 'name' => 'Cliente A']);
        Client::create(['tenant_id' => $tenantB->id, 'name' => 'Cliente B']);

        $response = $this->actingAs($superAdmin)->getJson('/api/clients');

        $response->assertOk();
        $this->assertCount(2, $response->json('data.data'));
    }

    public function test_saas_mode_requires_a_tenant_for_regular_users(): void
    {
        Config::set('tenancy.mode', 'saas');
        $user = User::factory()->create(['role' => 'admin']);
        $user->update(['tenant_id' => null]);

        $this->actingAs($user)
            ->getJson('/api/clients')
            ->assertForbidden();
    }

    public function test_commercial_models_are_scoped_to_the_current_tenant(): void
    {
        $tenantA = Tenant::create(['name' => 'Empresa A', 'status' => 'active']);
        $tenantB = Tenant::create(['name' => 'Empresa B', 'status' => 'active']);
        $userA = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenantA->id]);

        app()->forgetInstance('currentTenantId');
        (new Lead)->forceFill(['tenant_id' => $tenantA->id, 'name' => 'Lead A', 'email' => 'a@example.test', 'status' => 'novo'])->save();
        (new Lead)->forceFill(['tenant_id' => $tenantB->id, 'name' => 'Lead B', 'email' => 'b@example.test', 'status' => 'novo'])->save();
        (new Quote)->forceFill(['tenant_id' => $tenantA->id, 'quote_number' => 'A-001', 'title' => 'Orçamento A', 'status' => 'draft'])->save();
        (new Quote)->forceFill(['tenant_id' => $tenantB->id, 'quote_number' => 'B-001', 'title' => 'Orçamento B', 'status' => 'draft'])->save();

        $this->actingAs($userA)->getJson('/api/leads')->assertOk();

        app()->instance('currentTenantId', $tenantA->id);
        $this->assertSame(['Lead A'], Lead::query()->pluck('name')->all());
        $this->assertSame(['Orçamento A'], Quote::query()->pluck('title')->all());
    }
}
