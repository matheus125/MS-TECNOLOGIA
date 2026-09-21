<?php

namespace Tests\Feature;

use App\Models\ClientPipeline;
use App\Models\Invoice;
use App\Models\Goal;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\SupportTicket;
use App\Models\Tenant;
use App\Services\DashboardMetricsService;
use App\Services\GoalActualMetricsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardMetricsTest extends TestCase
{
    use RefreshDatabase;

    public function test_commercial_and_financial_kpis_use_source_formulas(): void
    {
        $tenant = Tenant::create(['name' => 'Tenant BI', 'status' => 'active']);
        app()->instance('currentTenantId', $tenant->id);
        Lead::create(['tenant_id' => $tenant->id, 'name' => 'Convertido', 'email' => 'a@example.test', 'status' => 'converted', 'converted_client_id' => null]);
        Lead::create(['tenant_id' => $tenant->id, 'name' => 'Aberto', 'email' => 'b@example.test', 'status' => 'new']);
        ClientPipeline::create(['tenant_id' => $tenant->id, 'stage' => 'proposal', 'status' => 'open', 'estimated_value' => 1000, 'probability' => 50]);
        Invoice::create(['tenant_id' => $tenant->id, 'number' => 'FAT-BI-1', 'description' => 'Serviço', 'amount' => 500, 'status' => 'pending', 'created_at' => now()]);
        Payment::create(['tenant_id' => $tenant->id, 'amount' => 200, 'status' => 'confirmed', 'payment_date' => now()->toDateString()]);

        $metrics = app(DashboardMetricsService::class)->calculate(now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString());
        $this->assertSame(2, $metrics['commercial']['leads']['value']);
        $this->assertSame(500.0, $metrics['commercial']['weighted_pipeline']['value']);
        $this->assertSame(500.0, $metrics['financial']['sold']['value']);
        $this->assertSame(200.0, $metrics['financial']['received']['value']);
        $this->assertSame('leads.created_at', $metrics['commercial']['leads']['source']);
        $this->assertSame('current', $metrics['financial']['received']['filter']['tenant']);
    }

    public function test_support_kpis_return_null_when_source_is_unavailable(): void
    {
        $tenant = Tenant::create(['name' => 'Tenant Suporte BI', 'status' => 'active']);
        app()->instance('currentTenantId', $tenant->id);
        SupportTicket::create(['tenant_id' => $tenant->id, 'title' => 'Chamado', 'description' => 'Problema', 'status' => 'open', 'priority' => 'medium']);
        $metrics = app(DashboardMetricsService::class)->calculate();
        $this->assertSame(1, $metrics['support']['volume']['value']);
        $this->assertNull($metrics['support']['csat']['value']);
        $this->assertContains('source_not_available', $metrics['support']['csat']['states']);
    }

    public function test_goal_actual_is_calculated_from_the_official_source_and_tenant_scope(): void
    {
        $tenant = Tenant::create(['name' => 'Tenant Metas BI', 'status' => 'active']);
        app()->instance('currentTenantId', $tenant->id);
        Payment::create(['tenant_id' => $tenant->id, 'amount' => 750, 'status' => 'confirmed', 'payment_date' => now()->toDateString()]);
        $goal = Goal::create([
            'tenant_id' => $tenant->id,
            'type' => 'financial',
            'title' => 'Receita do mês',
            'target_value' => 1000,
            'start_date' => now()->startOfMonth()->toDateString(),
            'end_date' => now()->endOfMonth()->toDateString(),
            'status' => 'active',
        ]);

        $metric = app(GoalActualMetricsService::class)->actual($goal);

        $this->assertSame(750.0, $metric['value']);
        $this->assertSame('payments.amount', $metric['source']);
        $this->assertSame('current', $metric['scope']['tenant']);
    }
}
