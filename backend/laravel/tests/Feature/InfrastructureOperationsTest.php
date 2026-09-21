<?php

namespace Tests\Feature;

use App\Models\MaintenanceSetting;
use App\Models\Tenant;
use App\Models\TenantSetting;
use App\Models\User;
use App\Services\ConfigurationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InfrastructureOperationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_maintenance_is_enforced_by_backend_and_admin_can_recover(): void
    {
        $tenant = Tenant::create(['name' => 'Tenant Manutenção', 'status' => 'active']);
        $user = User::factory()->create(['tenant_id' => $tenant->id, 'role' => 'cliente']);
        $admin = User::factory()->create(['tenant_id' => $tenant->id, 'role' => 'admin']);
        $this->actingAs($admin)->postJson('/api/maintenance/toggle', ['enabled' => true, 'message' => 'Atualização em andamento'])->assertOk();
        $this->actingAs($user)->getJson('/api/dashboard')->assertStatus(503);
        $this->actingAs($admin)->postJson('/api/maintenance/toggle', ['enabled' => false])->assertOk();
        $this->actingAs($user)->getJson('/api/dashboard')->assertOk();
    }

    public function test_tenant_configuration_overrides_global_configuration(): void
    {
        $tenant = Tenant::create(['name' => 'Tenant Config', 'status' => 'active']);
        TenantSetting::create(['tenant_id' => $tenant->id, 'key' => 'default_due_days', 'value' => '20', 'type' => 'integer']);
        $user = User::factory()->create(['tenant_id' => $tenant->id, 'role' => 'admin']);
        $this->assertSame(20, app(ConfigurationService::class)->value('default_due_days', $user, 10));
    }

    public function test_backup_run_does_not_report_success_without_a_valid_artifact(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->postJson('/api/backups/run', ['type' => 'full']);
        $this->assertContains($response->status(), [201, 422]);
        if ($response->status() === 201) {
            $this->assertSame('success', $response->json('data.status'));
            $this->assertNotEmpty($response->json('data.checksum'));
            $this->assertNotNull($response->json('data.validated_at'));
            $backupId = $response->json('data.id');
            $this->actingAs($admin)->postJson("/api/backups/{$backupId}/restore", ['dry_run' => true])->assertOk()->assertJsonPath('data.validated', true);
        }
    }
}
