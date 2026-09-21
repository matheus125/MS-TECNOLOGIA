<?php

namespace Tests\Feature;

use App\Models\SecurityEvent;
use App\Models\User;
use App\Models\UserConsent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAndPrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_check_requires_authentication(): void
    {
        $this->getJson('/api/system/health')->assertUnauthorized();
    }

    public function test_authenticated_user_can_open_health_check(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'status' => 'active']);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/system/health')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['status', 'database', 'server_time']]);
    }

    public function test_user_can_register_privacy_request(): void
    {
        $user = User::factory()->create(['role' => 'cliente', 'status' => 'active']);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/privacy-requests', [
                'type' => 'data_access',
                'description' => 'Quero acessar meus dados.',
            ])
            ->assertCreated()
            ->assertJsonPath('data.type', 'data_access');
    }

    public function test_user_can_accept_and_revoke_consent(): void
    {
        $user = User::factory()->create(['role' => 'cliente', 'status' => 'active']);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/user-consents/accept', [
                'type' => 'privacy_policy',
                'version' => '1.0',
            ])
            ->assertCreated();

        $this->assertDatabaseHas('user_consents', [
            'user_id' => $user->id,
            'type' => 'privacy_policy',
        ]);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/user-consents/revoke', ['type' => 'privacy_policy'])
            ->assertOk();

        $this->assertNotNull(UserConsent::first()->revoked_at);
    }

    public function test_admin_can_list_security_events(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        SecurityEvent::create([
            'user_id' => $admin->id,
            'type' => 'login_failed',
            'severity' => 'medium',
            'description' => 'Teste',
            'created_at' => now(),
        ]);

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/security-events')
            ->assertOk()
            ->assertJsonPath('data.data.0.type', 'login_failed');
    }
}
