<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Lead;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Proposal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommercialFlowTest extends TestCase
{
    use RefreshDatabase;

    private function commercial(): User
    {
        $tenant = Tenant::create(['name' => 'Comercial', 'status' => 'active']);
        $user = User::factory()->create(['role' => 'comercial', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        return $user;
    }

    public function test_lead_creation_duplicate_and_conversion_are_safe(): void
    {
        $user = $this->commercial();
        $payload = ['name' => 'Maria', 'email' => 'maria@example.test', 'source' => 'indicacao'];
        $this->actingAs($user)->postJson('/api/leads', $payload)->assertCreated();
        $this->actingAs($user)->postJson('/api/leads', $payload)->assertStatus(422);

        $lead = Lead::firstOrFail();
        $first = $this->actingAs($user)->postJson("/api/leads/{$lead->id}/convert-client")->assertCreated();
        $second = $this->actingAs($user)->postJson("/api/leads/{$lead->id}/convert-client")->assertOk();
        $this->assertSame($first->json('data.id'), $second->json('data.id'));
        $this->assertSame(1, Client::count());
    }

    public function test_pipeline_records_stage_history_and_rejects_invalid_transition(): void
    {
        $user = $this->commercial();
        $lead = Lead::forceCreate(['tenant_id' => $user->tenant_id, 'name' => 'Lead', 'email' => 'lead@example.test', 'status' => 'new']);
        $response = $this->actingAs($user)->postJson('/api/client-pipeline', ['lead_id' => $lead->id, 'stage' => 'lead']);
        $response->assertCreated();
        $pipelineId = $response->json('data.id');
        $this->actingAs($user)->putJson("/api/client-pipeline/{$pipelineId}", ['stage' => 'contacted'])->assertOk();
        $this->actingAs($user)->putJson("/api/client-pipeline/{$pipelineId}", ['stage' => 'lead'])->assertStatus(422);
        $this->assertDatabaseHas('client_pipeline_histories', ['client_pipeline_id' => $pipelineId, 'to_stage' => 'contacted']);
    }

    public function test_quote_items_calculate_total_and_approval_is_idempotent(): void
    {
        $user = $this->commercial();
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $user->tenant_id]);
        $client = Client::create(['name' => 'Cliente', 'email' => 'cliente@example.test', 'origin' => 'manual', 'status' => 'active']);
        $quoteResponse = $this->actingAs($user)->postJson('/api/quotes', ['client_id' => $client->id, 'title' => 'Orçamento']);
        $quote = $quoteResponse->assertCreated()->json('data');
        $this->actingAs($user)->postJson('/api/quotes/'.$quote['id'].'/items', ['description' => 'Serviço', 'quantity' => 2, 'unit_value' => 100])->assertCreated();
        $this->actingAs($user)->postJson('/api/quotes/'.$quote['id'].'/send')->assertOk();
        $this->actingAs($admin)->postJson('/api/quotes/'.$quote['id'].'/approve')->assertOk();
        $this->actingAs($admin)->postJson('/api/quotes/'.$quote['id'].'/approve')->assertStatus(422);
        $this->assertDatabaseHas('quotes', ['id' => $quote['id'], 'total' => 200]);
    }

    public function test_user_without_commercial_permission_is_denied(): void
    {
        $user = User::factory()->create(['role' => 'cliente']);
        $this->actingAs($user)->postJson('/api/leads', ['name' => 'Lead', 'email' => 'blocked@example.test'])->assertForbidden();
    }

    public function test_invalid_lead_transition_requires_reason_and_records_history(): void
    {
        $user = $this->commercial();
        $lead = Lead::forceCreate(['tenant_id' => $user->tenant_id, 'name' => 'Lead', 'email' => 'state@example.test', 'status' => 'new']);
        $this->actingAs($user)->putJson("/api/leads/{$lead->id}", ['status' => 'converted'])->assertStatus(422);
        $this->actingAs($user)->putJson("/api/leads/{$lead->id}", ['status' => 'lost', 'loss_reason' => 'Sem orçamento'])->assertOk();
        $this->actingAs($user)->putJson("/api/leads/{$lead->id}", ['status' => 'qualified'])->assertStatus(422);
        $this->assertDatabaseHas('lead_status_histories', ['lead_id' => $lead->id, 'to_status' => 'lost', 'reason' => 'Sem orçamento']);
    }

    public function test_proposal_versions_are_preserved_and_accepted_proposal_is_immutable(): void
    {
        $user = $this->commercial();
        $client = Client::create(['name' => 'Cliente', 'email' => 'version@example.test', 'origin' => 'manual', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $user->tenant_id]);
        $proposal = $this->actingAs($user)->postJson('/api/proposals', ['client_id' => $client->id, 'title' => 'Versão 1'])->assertCreated()->json('data');
        $this->actingAs($user)->putJson('/api/proposals/'.$proposal['id'], ['title' => 'Versão 2'])->assertOk();
        $this->assertDatabaseHas('proposal_versions', ['proposal_id' => $proposal['id'], 'version' => 1]);
        $this->actingAs($user)->postJson('/api/proposals/'.$proposal['id'].'/send')->assertOk();
        $this->actingAs($admin)->postJson('/api/proposals/'.$proposal['id'].'/approve')->assertOk();
        $this->actingAs($user)->putJson('/api/proposals/'.$proposal['id'], ['title' => 'Alteração indevida'])->assertStatus(422);
    }

    public function test_tenant_cannot_access_commercial_record_from_another_tenant(): void
    {
        $userA = $this->commercial();
        $quote = \App\Models\Quote::forceCreate(['tenant_id' => $userA->tenant_id, 'quote_number' => 'TEN-1', 'title' => 'Privado', 'status' => 'draft']);
        $tenantB = Tenant::create(['name' => 'Outro tenant', 'status' => 'active']);
        $userB = User::factory()->create(['role' => 'comercial', 'tenant_id' => $tenantB->id]);
        $this->actingAs($userB)->getJson('/api/quotes/'.$quote->id)->assertForbidden();
    }
}
