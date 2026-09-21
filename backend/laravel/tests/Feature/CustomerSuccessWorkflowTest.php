<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Contract;
use App\Models\CustomerSuccessAccount;
use App\Models\Invoice;
use App\Models\ServiceProject;
use App\Models\ServiceRating;
use App\Models\SupportTicket;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerSuccessWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function context(string $role = 'customer_success'): array
    {
        $tenant = Tenant::create(['name' => 'Tenant CS', 'status' => 'active']);
        $user = User::factory()->create(['role' => $role, 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $client = Client::create(['tenant_id' => $tenant->id, 'name' => 'Cliente CS', 'status' => 'active']);
        return [$tenant, $user, $client];
    }

    public function test_dashboard_reports_real_health_sources_and_documented_formula(): void
    {
        [$tenant, $user, $client] = $this->context();
        $account = CustomerSuccessAccount::create(['tenant_id' => $tenant->id, 'client_id' => $client->id, 'owner_user_id' => $user->id, 'health_mode' => 'automated']);
        SupportTicket::create(['tenant_id' => $tenant->id, 'client_id' => $client->id, 'title' => 'Urgente', 'description' => 'x', 'priority' => 'urgent', 'status' => 'open', 'sla_status' => 'breached']);
        Invoice::create(['tenant_id' => $tenant->id, 'client_id' => $client->id, 'number' => 'FAT-CS-1', 'description' => 'x', 'amount' => 100, 'due_date' => now()->subDay(), 'status' => 'pending']);
        $response = $this->actingAs($user)->getJson('/api/customer-success/accounts/'.$account->id);
        $response->assertOk()->assertJsonPath('data.health.mode', 'automated')->assertJsonPath('data.health.score', 40);
        $this->assertCount(4, $response->json('data.signals'));
        $this->assertSame('max(0, 100 - deductions capped by signal)', $response->json('data.health.formula'));
    }

    public function test_manual_health_does_not_invent_score_and_expansion_is_only_opportunity(): void
    {
        [$tenant, $user, $client] = $this->context();
        $account = CustomerSuccessAccount::create(['tenant_id' => $tenant->id, 'client_id' => $client->id, 'owner_user_id' => $user->id, 'manual_health' => 'attention']);
        $this->actingAs($user)->getJson('/api/customer-success/accounts/'.$account->id)->assertJsonPath('data.health.score', null)->assertJsonPath('data.health.classification', 'attention');
        $this->actingAs($user)->postJson('/api/customer-success/accounts/'.$account->id.'/expansion-opportunity', ['estimated_value' => 500])->assertCreated()->assertJsonPath('data.source', 'customer_success');
        $this->assertDatabaseHas('client_pipeline', ['client_id' => $client->id, 'source' => 'customer_success', 'status' => 'open']);
    }

    public function test_renewal_windows_preserve_contract_and_customer_success_can_renew(): void
    {
        [$tenant, $user, $client] = $this->context();
        $contract = Contract::create(['tenant_id' => $tenant->id, 'client_id' => $client->id, 'title' => 'Plano', 'contract_number' => 'CTR-CS-1', 'status' => 'active', 'start_date' => now()->subYear(), 'end_date' => now()->addDays(30), 'value' => 100]);
        CustomerSuccessAccount::create(['tenant_id' => $tenant->id, 'client_id' => $client->id, 'owner_user_id' => $user->id]);
        $this->actingAs($user)->getJson('/api/customer-success/dashboard')->assertOk()->assertJsonPath('data.renewal_windows.2', 30);
        $this->actingAs($user)->postJson('/api/contracts/'.$contract->id.'/renew', ['start_date' => now()->addDay()->toDateString(), 'end_date' => now()->addYear()->toDateString()])->assertCreated();
        $this->assertDatabaseHas('contracts', ['renewed_from_id' => $contract->id]);
        $this->assertSame('active', $contract->fresh()->status);
    }

    public function test_churn_requires_cancelled_contract_without_another_current_cycle(): void
    {
        [$tenant, $user, $client] = $this->context();
        $account = CustomerSuccessAccount::create(['tenant_id' => $tenant->id, 'client_id' => $client->id, 'owner_user_id' => $user->id]);
        Contract::create(['tenant_id' => $tenant->id, 'client_id' => $client->id, 'title' => 'Cancelado', 'contract_number' => 'CTR-CS-2', 'status' => 'cancelled']);
        $this->actingAs($user)->getJson('/api/customer-success/accounts/'.$account->id)->assertJsonPath('data.churn', true);
        Contract::create(['tenant_id' => $tenant->id, 'client_id' => $client->id, 'title' => 'Atual', 'contract_number' => 'CTR-CS-3', 'status' => 'active']);
        $this->actingAs($user)->getJson('/api/customer-success/accounts/'.$account->id)->assertJsonPath('data.churn', false);
    }

    public function test_customer_success_is_tenant_scoped_and_clients_cannot_open_dashboard(): void
    {
        [$tenant, $user, $client] = $this->context();
        $account = CustomerSuccessAccount::create(['tenant_id' => $tenant->id, 'client_id' => $client->id, 'owner_user_id' => $user->id]);
        $otherTenant = Tenant::create(['name' => 'Outro', 'status' => 'active']);
        $other = User::factory()->create(['role' => 'customer_success', 'tenant_id' => $otherTenant->id]);
        $this->actingAs($other)->getJson('/api/customer-success/accounts/'.$account->id)->assertForbidden();
        $clientUser = User::factory()->create(['role' => 'cliente', 'tenant_id' => $tenant->id]);
        $this->actingAs($clientUser)->getJson('/api/customer-success/dashboard')->assertForbidden();
    }
}
