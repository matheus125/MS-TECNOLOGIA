<?php

namespace Tests\Feature;

use App\Models\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaasPublicRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_plans_are_listed(): void
    {
        Plan::create([
            'name' => 'Teste',
            'price' => 99,
            'billing_cycle' => 'monthly',
            'status' => 'active',
        ]);

        $this->getJson('/api/public/plans')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Teste');
    }

    public function test_public_company_registration_is_saved(): void
    {
        $plan = Plan::create([
            'name' => 'Teste',
            'price' => 99,
            'billing_cycle' => 'monthly',
            'status' => 'active',
        ]);

        $this->postJson('/api/public/tenant-registration', [
            'company_name' => 'Empresa Teste',
            'responsible_name' => 'Responsável',
            'responsible_email' => 'responsavel@example.com',
            'selected_plan_id' => $plan->id,
        ])->assertCreated();

        $this->assertDatabaseHas('tenant_registrations', [
            'company_name' => 'Empresa Teste',
            'status' => 'pending',
        ]);
    }
}
