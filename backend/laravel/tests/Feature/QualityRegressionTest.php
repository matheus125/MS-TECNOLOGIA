<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QualityRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_pagination_returns_full_dataset_metadata_beyond_default_page(): void
    {
        $tenant = Tenant::create(['name' => 'Paginação', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        for ($index = 1; $index <= 25; $index++) Client::create(['tenant_id' => $tenant->id, 'name' => 'Cliente '.$index]);

        $response = $this->actingAs($admin)->getJson('/api/clients?per_page=20');
        $response->assertOk()->assertJsonPath('data.total', 25)->assertJsonPath('data.per_page', 20)->assertJsonPath('data.last_page', 2);
        $this->assertCount(20, $response->json('data.data'));
    }

    public function test_client_creation_cannot_mass_assign_tenant_or_internal_fields(): void
    {
        $tenant = Tenant::create(['name' => 'Mass assignment', 'status' => 'active']);
        $otherTenant = Tenant::create(['name' => 'Outro tenant', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);

        $response = $this->actingAs($admin)->postJson('/api/clients', [
            'name' => 'Seguro', 'email' => 'seguro@example.test', 'tenant_id' => $otherTenant->id, 'status' => 'active',
        ]);
        $response->assertCreated();
        $this->assertDatabaseHas('clients', ['email' => 'seguro@example.test', 'tenant_id' => $tenant->id]);
        $this->assertDatabaseMissing('clients', ['email' => 'seguro@example.test', 'tenant_id' => $otherTenant->id]);
    }
}
