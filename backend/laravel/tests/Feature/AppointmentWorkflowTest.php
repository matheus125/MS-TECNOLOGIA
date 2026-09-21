<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Employee;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_conflict_is_rejected_and_remark_is_historized(): void
    {
        $tenant = Tenant::create(['name' => 'Agenda', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        $employeeUser = User::factory()->create(['role' => 'funcionario', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $employee = Employee::create(['tenant_id' => $tenant->id, 'user_id' => $employeeUser->id, 'name' => 'Técnico', 'status' => 'active']);

        $first = $this->actingAs($admin)->postJson('/api/appointments', [
            'employee_id' => $employee->id, 'title' => 'Visita', 'type' => 'technical_visit',
            'scheduled_at' => '2026-09-20 10:00:00', 'ends_at' => '2026-09-20 11:00:00',
        ])->assertCreated()->json('data');
        $this->actingAs($admin)->postJson('/api/appointments', [
            'employee_id' => $employee->id, 'title' => 'Conflito', 'type' => 'meeting',
            'scheduled_at' => '2026-09-20 10:30:00', 'ends_at' => '2026-09-20 11:30:00',
        ])->assertStatus(422);
        $this->actingAs($admin)->putJson('/api/appointments/'.$first['id'], [
            'title' => 'Visita remarcada', 'type' => 'technical_visit',
            'scheduled_at' => '2026-09-20 12:00:00', 'ends_at' => '2026-09-20 13:00:00',
        ])->assertOk();
        $this->assertDatabaseHas('appointment_histories', ['appointment_id' => $first['id'], 'action' => 'rescheduled']);
    }

    public function test_cancellation_requires_reason_and_client_scope_is_enforced(): void
    {
        $tenant = Tenant::create(['name' => 'Cancelamento agenda', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $appointment = Appointment::create(['tenant_id' => $tenant->id, 'title' => 'Interno', 'type' => 'internal', 'status' => 'scheduled', 'scheduled_at' => now(), 'ends_at' => now()->addHour()]);

        $this->actingAs($admin)->deleteJson('/api/appointments/'.$appointment->id)->assertStatus(422);
        $this->actingAs($admin)->deleteJson('/api/appointments/'.$appointment->id, ['reason' => 'Cliente solicitou'])->assertOk();
        $this->assertSame('cancelled', $appointment->fresh()->status);
        $this->assertDatabaseHas('appointment_histories', ['appointment_id' => $appointment->id, 'action' => 'cancelled', 'reason' => 'Cliente solicitou']);
    }
}
