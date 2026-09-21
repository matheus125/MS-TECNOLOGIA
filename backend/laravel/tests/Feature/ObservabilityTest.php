<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ObservabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_request_id_is_echoed_and_audit_log_keeps_the_same_context(): void
    {
        $tenant = Tenant::create(['name' => 'Observabilidade', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        $requestId = 'quality-23-001';
        $response = $this->actingAs($admin)->withHeader('X-Request-Id', $requestId)->postJson('/api/clients', ['name' => 'Cliente observado']);
        $response->assertCreated()->assertHeader('X-Request-Id', $requestId);
        $this->assertDatabaseHas('audit_logs', ['action' => 'create_client', 'request_id' => $requestId]);
    }

    public function test_invalid_request_id_is_replaced_by_safe_identifier(): void
    {
        $tenant = Tenant::create(['name' => 'Observabilidade 2', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        $response = $this->actingAs($admin)->withHeader('X-Request-Id', "bad value\n")->getJson('/api/system/health');
        $response->assertOk();
        $this->assertMatchesRegularExpression('/^[0-9a-f-]{36}$/', (string) $response->headers->get('X-Request-Id'));
    }
}
