<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Contract;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Client360ContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_manual_client_has_360_view_and_contract_lifecycle(): void
    {
        $tenant = Tenant::create(['name' => 'Cliente 360', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        $clientUser = User::factory()->create(['role' => 'cliente', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $client = Client::create(['user_id' => $clientUser->id, 'name' => 'Empresa 360', 'email' => '360@example.test', 'origin' => 'manual', 'status' => 'active']);

        $created = $this->actingAs($admin)->postJson('/api/contracts', [
            'client_id' => $client->id, 'title' => 'Contrato suporte', 'start_date' => '2026-01-01',
            'end_date' => '2026-12-31', 'value' => 1200,
        ])->assertCreated()->json('data');
        $this->assertStringStartsWith('CTR-2026-', $created['contract_number']);
        $this->actingAs($admin)->postJson('/api/contracts/'.$created['id'].'/send')->assertOk();
        $accepted = $this->actingAs($clientUser)->postJson('/api/contracts/'.$created['id'].'/accept')->assertOk();
        $this->actingAs($clientUser)->postJson('/api/contracts/'.$created['id'].'/accept')->assertOk();
        $this->assertSame('active', Contract::find($created['id'])->status);

        $overview = $this->actingAs($clientUser)->getJson('/api/clients/'.$client->id.'/360')->assertOk();
        $overview->assertJsonPath('data.summary.client.origin', 'manual');
        $overview->assertJsonPath('data.summary.contracts', 1);
        $this->assertNotNull($accepted->json('data.id'));
    }

    public function test_contract_renewal_preserves_previous_cycle_and_cancel_requires_reason(): void
    {
        $tenant = Tenant::create(['name' => 'Renovação', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $client = Client::create(['name' => 'Cliente', 'email' => 'renew@example.test', 'origin' => 'lead', 'status' => 'active']);
        $contract = Contract::forceCreate(['tenant_id' => $tenant->id, 'client_id' => $client->id, 'title' => 'Contrato', 'contract_number' => 'CTR-2026-0099', 'status' => 'active', 'value' => 100]);
        $renewed = $this->actingAs($admin)->postJson('/api/contracts/'.$contract->id.'/renew', ['start_date' => '2027-01-01', 'end_date' => '2027-12-31'])->assertCreated()->json('data');
        $this->assertSame($contract->id, $renewed['renewed_from_id']);
        $this->assertSame('active', $contract->fresh()->status);
        $this->actingAs($admin)->deleteJson('/api/contracts/'.$renewed['id'])->assertStatus(422);
        $this->actingAs($admin)->deleteJson('/api/contracts/'.$renewed['id'], ['cancellation_reason' => 'Encerramento solicitado'])->assertOk();
        $this->assertSame('cancelled', Contract::find($renewed['id'])->status);
    }

    public function test_client_cannot_open_another_client_360_view(): void
    {
        $tenant = Tenant::create(['name' => 'Isolamento 360', 'status' => 'active']);
        $userA = User::factory()->create(['role' => 'cliente', 'tenant_id' => $tenant->id]);
        $userB = User::factory()->create(['role' => 'cliente', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $clientA = Client::create(['user_id' => $userA->id, 'name' => 'A', 'origin' => 'manual', 'status' => 'active']);
        $this->actingAs($userB)->getJson('/api/clients/'.$clientA->id.'/360')->assertForbidden();
    }
}
