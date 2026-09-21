<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\EmployeeOffboarding;
use App\Models\EmployeeTask;
use App\Models\Payroll;
use App\Models\Tenant;
use App\Models\TimeEntry;
use App\Models\User;
use App\Models\Vacation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HrWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_code_and_time_entry_are_owned_by_authenticated_employee(): void
    {
        [$tenant, $admin] = $this->context();
        $employeeUser = User::factory()->create(['role' => 'funcionario', 'tenant_id' => $tenant->id]);
        $other = Employee::create(['tenant_id' => $tenant->id, 'name' => 'Outro', 'status' => 'active']);
        $employee = Employee::create(['tenant_id' => $tenant->id, 'user_id' => $employeeUser->id, 'name' => 'Funcionário', 'status' => 'active']);

        $this->actingAs($employeeUser)->postJson('/api/time-entries', [
            'employee_id' => $other->id,
            'type' => 'check_in',
        ])->assertForbidden();
        $this->actingAs($employeeUser)->postJson('/api/time-entries', [
            'type' => 'check_in',
        ])->assertCreated();
        $this->assertSame($employee->id, TimeEntry::latest('id')->value('employee_id'));
        $this->actingAs($employeeUser)->postJson('/api/employees', ['name' => 'Não permitido'])->assertForbidden();
    }

    public function test_vacation_requires_owner_and_state_transitions_are_idempotent(): void
    {
        [$tenant, $admin] = $this->context();
        $employeeUser = User::factory()->create(['role' => 'funcionario', 'tenant_id' => $tenant->id]);
        $employee = Employee::create(['tenant_id' => $tenant->id, 'user_id' => $employeeUser->id, 'name' => 'Funcionário', 'status' => 'active']);

        $vacation = $this->actingAs($employeeUser)->postJson('/api/vacations', [
            'start_date' => '2026-10-01', 'end_date' => '2026-10-05',
        ])->assertCreated()->json('data');
        $this->actingAs($admin)->postJson('/api/vacations/'.$vacation['id'].'/approve')->assertOk();
        $this->actingAs($admin)->postJson('/api/vacations/'.$vacation['id'].'/approve')->assertOk();
        $this->assertSame('approved', Vacation::find($vacation['id'])->status);
    }

    public function test_offboarding_revokes_access_and_unassigns_open_tasks(): void
    {
        [$tenant, $admin] = $this->context();
        $employeeUser = User::factory()->create(['role' => 'funcionario', 'tenant_id' => $tenant->id]);
        $employee = Employee::create(['tenant_id' => $tenant->id, 'user_id' => $employeeUser->id, 'name' => 'Desligado', 'status' => 'active']);
        $task = EmployeeTask::create(['tenant_id' => $tenant->id, 'employee_id' => $employee->id, 'title' => 'Tarefa aberta', 'status' => 'pending']);
        $offboarding = EmployeeOffboarding::create(['tenant_id' => $tenant->id, 'employee_id' => $employee->id, 'status' => 'pending']);

        $this->actingAs($admin)->postJson('/api/employee-offboardings/'.$offboarding->id.'/start')->assertOk();
        $this->assertSame('inactive', $employee->fresh()->status);
        $this->assertNull($task->fresh()->employee_id);
        $this->actingAs($admin)->postJson('/api/employee-offboardings/'.$offboarding->id.'/complete')->assertOk();
        $this->assertSame('completed', $offboarding->fresh()->status);
    }

    public function test_payroll_is_scoped_to_owner_for_employee_and_not_official(): void
    {
        [$tenant, $admin] = $this->context();
        $employeeUser = User::factory()->create(['role' => 'funcionario', 'tenant_id' => $tenant->id]);
        $employee = Employee::create(['tenant_id' => $tenant->id, 'user_id' => $employeeUser->id, 'name' => 'Funcionário', 'status' => 'active']);
        Payroll::create(['tenant_id' => $tenant->id, 'employee_id' => $employee->id, 'reference_month' => '2026-09-01', 'base_salary' => 1000, 'net_salary' => 1000, 'status' => 'draft']);
        $response = $this->actingAs($employeeUser)->getJson('/api/payrolls')->assertOk();
        $this->assertFalse($response->json('data.data.0.is_official'));
    }

    private function context(): array
    {
        $tenant = Tenant::create(['name' => 'RH', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        return [$tenant, $admin];
    }
}
