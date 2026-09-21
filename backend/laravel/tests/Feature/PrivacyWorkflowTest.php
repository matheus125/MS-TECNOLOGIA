<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\PrivacyRequest;
use App\Models\Tenant;
use App\Models\User;
use App\Models\UserConsent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrivacyWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_deletion_request_requires_approval_and_anonymizes_without_destroying_history(): void
    {
        $tenant = Tenant::create(['name' => 'Tenant LGPD', 'status' => 'active']);
        $user = User::factory()->create(['tenant_id' => $tenant->id, 'role' => 'cliente', 'email' => 'titular@example.test']);
        $client = Client::create(['tenant_id' => $tenant->id, 'user_id' => $user->id, 'name' => 'Titular', 'email' => $user->email, 'document' => '123']);
        $request = PrivacyRequest::create(['tenant_id' => $tenant->id, 'user_id' => $user->id, 'client_id' => $client->id, 'type' => 'data_deletion', 'status' => 'pending', 'requested_at' => now()]);
        $admin = User::factory()->create(['tenant_id' => $tenant->id, 'role' => 'admin']);

        $this->actingAs($admin)->postJson("/api/privacy-requests/{$request->id}/execute")->assertStatus(422);
        foreach (['identity_verified', 'in_review', 'approved'] as $status) {
            $this->actingAs($admin)->putJson("/api/privacy-requests/{$request->id}", ['status' => $status])->assertOk();
        }
        $this->actingAs($admin)->postJson("/api/privacy-requests/{$request->id}/execute")->assertOk();
        $this->assertDatabaseHas('privacy_requests', ['id' => $request->id, 'status' => 'completed']);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'email' => 'anon-'.$user->id.'@invalid.local']);
        $this->assertDatabaseHas('clients', ['id' => $client->id, 'document' => null]);
    }

    public function test_export_requires_approved_request_and_is_limited_to_owner(): void
    {
        $tenant = Tenant::create(['name' => 'Tenant Export', 'status' => 'active']);
        $owner = User::factory()->create(['tenant_id' => $tenant->id, 'role' => 'cliente']);
        $other = User::factory()->create(['tenant_id' => $tenant->id, 'role' => 'cliente']);
        $request = PrivacyRequest::create(['tenant_id' => $tenant->id, 'user_id' => $owner->id, 'type' => 'data_export', 'status' => 'pending']);
        $this->actingAs($owner)->getJson("/api/privacy-requests/{$request->id}/export")->assertStatus(422);
        $this->actingAs($other)->getJson("/api/privacy-requests/{$request->id}/export")->assertForbidden();
    }

    public function test_consent_records_purpose_and_revocation_status(): void
    {
        $user = User::factory()->create(['role' => 'cliente']);
        $this->actingAs($user)->postJson('/api/user-consents/accept', ['type' => 'marketing', 'version' => '2.0', 'purpose' => 'Campanhas'])->assertCreated();
        $this->actingAs($user)->postJson('/api/user-consents/revoke', ['type' => 'marketing'])->assertOk();
        $this->assertDatabaseHas('user_consents', ['user_id' => $user->id, 'purpose' => 'Campanhas', 'status' => 'revoked']);
    }
}
