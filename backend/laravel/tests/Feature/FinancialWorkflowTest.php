<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Tenant;
use App\Models\User;
use App\Services\InvoiceLifecycleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinancialWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_overdue_status_is_updated_by_lifecycle_service_not_invoice_listing(): void
    {
        [$tenant, $admin, $client] = $this->context();
        $invoice = Invoice::create([
            'tenant_id' => $tenant->id, 'client_id' => $client->id,
            'number' => 'FAT-2026-000000', 'description' => 'Vencida',
            'amount' => 10, 'due_date' => today()->subDay(), 'status' => 'pending',
        ]);

        $this->actingAs($admin)->getJson('/api/invoices')->assertOk();
        $this->assertSame('pending', $invoice->fresh()->status);

        $this->assertSame(1, app(InvoiceLifecycleService::class)->markOverdue());
        $this->assertSame('overdue', $invoice->fresh()->status);
    }

    public function test_partial_multiple_and_idempotent_payment_reconcile_invoice_balance(): void
    {
        [$tenant, $admin, $client] = $this->context();
        $invoice = Invoice::create([
            'tenant_id' => $tenant->id,
            'client_id' => $client->id,
            'number' => 'FAT-2026-000001',
            'description' => 'Serviço mensal',
            'amount' => 100,
            'due_date' => today()->addDay(),
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->withHeader('Idempotency-Key', 'pay-1')->postJson('/api/payments', [
            'invoice_id' => $invoice->id, 'amount' => 30,
        ])->assertCreated();
        $this->actingAs($admin)->withHeader('Idempotency-Key', 'pay-1')->postJson('/api/payments', [
            'invoice_id' => $invoice->id, 'amount' => 30,
        ])->assertCreated();
        $this->actingAs($admin)->withHeader('Idempotency-Key', 'pay-2')->postJson('/api/payments', [
            'invoice_id' => $invoice->id, 'amount' => 70,
        ])->assertCreated();

        $invoice->refresh();
        $this->assertSame('paid', $invoice->status);
        $this->assertSame('0.00', $invoice->balance);
        $this->assertSame(2, Payment::where('invoice_id', $invoice->id)->count());
    }

    public function test_overpayment_is_rejected_and_estorno_reopens_balance(): void
    {
        [$tenant, $admin, $client] = $this->context();
        $invoice = Invoice::create([
            'tenant_id' => $tenant->id, 'client_id' => $client->id,
            'number' => 'FAT-2026-000002', 'description' => 'Projeto',
            'amount' => 100, 'due_date' => today()->addDay(), 'status' => 'pending',
        ]);

        $this->actingAs($admin)->postJson('/api/payments', [
            'invoice_id' => $invoice->id, 'amount' => 101,
        ])->assertStatus(422);
        $payment = $this->actingAs($admin)->postJson('/api/payments', [
            'invoice_id' => $invoice->id, 'amount' => 100,
        ])->assertCreated()->json('data');

        $this->actingAs($admin)->postJson('/api/payments/'.$payment['id'].'/reverse', [
            'reason' => 'Transação cancelada',
        ])->assertOk();
        $this->assertSame('pending', $invoice->fresh()->status);
        $this->assertSame('100.00', $invoice->fresh()->balance);
        $this->actingAs($admin)->postJson('/api/payments/'.$payment['id'].'/reverse')->assertOk();
        $this->assertSame(1, Payment::where('invoice_id', $invoice->id)->count());
    }

    public function test_payment_and_invoice_are_isolated_by_tenant(): void
    {
        [$tenantA, $adminA, $clientA] = $this->context('A');
        $invoice = Invoice::create([
            'tenant_id' => $tenantA->id, 'client_id' => $clientA->id,
            'number' => 'FAT-2026-000003', 'description' => 'Isolamento',
            'amount' => 50, 'status' => 'pending',
        ]);
        $tenantB = Tenant::create(['name' => 'B', 'status' => 'active']);
        $adminB = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenantB->id]);

        $this->actingAs($adminB)->postJson('/api/payments', [
            'invoice_id' => $invoice->id, 'amount' => 10,
        ])->assertNotFound();
        $this->actingAs($adminB)->getJson('/api/invoices/'.$invoice->id)->assertNotFound();
    }

    private function context(string $suffix = ''): array
    {
        $tenant = Tenant::create(['name' => 'Financeiro '.$suffix, 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $client = Client::create(['tenant_id' => $tenant->id, 'name' => 'Cliente '.$suffix, 'origin' => 'manual', 'status' => 'active']);

        return [$tenant, $admin, $client];
    }
}
