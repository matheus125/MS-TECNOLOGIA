<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Permission;
use App\Models\Tenant;
use App\Models\User;
use App\Models\UserPermission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_direct_permission_deny_is_applied_to_api_route(): void
    {
        $tenant = Tenant::create(['name' => 'Permissões', 'status' => 'active']);
        $user = User::factory()->create(['role' => 'comercial', 'tenant_id' => $tenant->id]);
        $permission = Permission::where('name', 'clients.view')->firstOrFail();
        UserPermission::create(['user_id' => $user->id, 'permission_id' => $permission->id, 'allowed' => false]);

        $this->actingAs($user)->getJson('/api/clients')->assertForbidden();
    }

    public function test_internal_notes_are_not_available_to_client(): void
    {
        $tenant = Tenant::create(['name' => 'Notas', 'status' => 'active']);
        $clientUser = User::factory()->create(['role' => 'cliente', 'tenant_id' => $tenant->id]);
        $this->actingAs($clientUser)->getJson('/api/internal-notes?related_type=Client&related_id=1')->assertForbidden();
    }

    public function test_client_cannot_access_another_tenant_client_by_direct_api_id(): void
    {
        $tenantA = Tenant::create(['name' => 'A', 'status' => 'active']);
        $tenantB = Tenant::create(['name' => 'B', 'status' => 'active']);
        $clientUser = User::factory()->create(['role' => 'cliente', 'tenant_id' => $tenantB->id]);
        app()->instance('currentTenantId', $tenantA->id);
        $client = Client::create(['tenant_id' => $tenantA->id, 'name' => 'Privado']);

        $response = $this->actingAs($clientUser)->getJson('/api/clients/'.$client->id);
        $this->assertContains($response->status(), [403, 404]);
    }
}
