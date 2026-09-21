<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\OperationalStatusHistory;
use App\Models\ServiceOrder;
use App\Models\ServiceProject;
use App\Models\RecurringService;
use App\Models\Invoice;
use App\Services\RecurringInvoiceService;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationalWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_and_service_order_follow_operational_states_and_acceptance_is_idempotent(): void
    {
        $tenant = Tenant::create(['name' => 'Operações', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        $clientUser = User::factory()->create(['role' => 'cliente', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $client = Client::create(['user_id' => $clientUser->id, 'name' => 'Cliente OS', 'origin' => 'manual', 'status' => 'active']);

        $project = $this->actingAs($admin)->postJson('/api/service-projects', [
            'client_id' => $client->id,
            'title' => 'Implantação',
        ])->assertCreated()->json('data');
        $this->actingAs($admin)->putJson('/api/service-projects/'.$project['id'], ['status' => 'completed'])->assertStatus(422);
        $this->actingAs($admin)->putJson('/api/service-projects/'.$project['id'], ['status' => 'active'])->assertOk();

        $order = $this->actingAs($admin)->postJson('/api/service-orders', [
            'client_id' => $client->id,
            'service_project_id' => $project['id'],
            'title' => 'Instalação técnica',
        ])->assertCreated()->json('data');
        $this->actingAs($admin)->postJson('/api/service-orders/'.$order['id'].'/finish', [
            'technical_report' => 'Relatório sem início não permitido.',
        ])->assertStatus(422);

        $this->actingAs($admin)->postJson('/api/service-orders/'.$order['id'].'/start')->assertOk();
        $this->actingAs($admin)->postJson('/api/service-orders/'.$order['id'].'/finish', [
            'technical_report' => 'Instalação concluída e validada no ambiente.',
        ])->assertOk();

        $this->actingAs($clientUser)->postJson('/api/service-orders/'.$order['id'].'/accept')->assertOk();
        $this->actingAs($clientUser)->postJson('/api/service-orders/'.$order['id'].'/accept')->assertOk();

        $this->assertSame('accepted', ServiceOrder::find($order['id'])->status);
        $this->assertSame(4, OperationalStatusHistory::where('entity_type', 'service_order')->where('entity_id', $order['id'])->count());
    }

    public function test_client_cannot_operate_another_tenant_service_order(): void
    {
        $tenantA = Tenant::create(['name' => 'Tenant A', 'status' => 'active']);
        $tenantB = Tenant::create(['name' => 'Tenant B', 'status' => 'active']);
        $adminA = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenantA->id]);
        $adminB = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenantB->id]);
        app()->instance('currentTenantId', $tenantA->id);
        $clientA = Client::create(['name' => 'Cliente A', 'origin' => 'manual', 'status' => 'active']);
        $order = ServiceOrder::create(['tenant_id' => $tenantA->id, 'client_id' => $clientA->id, 'number' => 'OS-TEST-1', 'title' => 'OS A', 'status' => 'open', 'created_by' => $adminA->id]);

        app()->instance('currentTenantId', $tenantB->id);
        $this->actingAs($adminB)->getJson('/api/service-orders/'.$order->id)->assertNotFound();
    }

    public function test_recurring_service_cannot_bill_the_same_competence_twice(): void
    {
        $tenant = Tenant::create(['name' => 'Recorrência', 'status' => 'active']);
        app()->instance('currentTenantId', $tenant->id);
        $client = Client::create(['name' => 'Cliente Recorrente', 'origin' => 'manual', 'status' => 'active']);
        $service = RecurringService::create([
            'tenant_id' => $tenant->id,
            'client_id' => $client->id,
            'description' => 'Suporte mensal',
            'monthly_value' => 100,
            'billing_day' => 1,
            'billing_frequency' => 'monthly',
            'next_billing_date' => today(),
            'auto_generate_invoice' => true,
            'status' => 'active',
        ]);

        $this->assertSame(1, app(RecurringInvoiceService::class)->generateDueInvoices());
        $service->update(['next_billing_date' => today()]);
        $this->assertSame(0, app(RecurringInvoiceService::class)->generateDueInvoices());
        $this->assertSame(1, Invoice::where('recurring_service_id', $service->id)->count());
    }
}
