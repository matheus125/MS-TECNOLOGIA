<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\EmployeeTask;
use App\Models\EmployeeTaskStatusHistory;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TaskCollaborationTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_owner_scope_applies_to_task_comments_and_attachments(): void
    {
        Storage::fake('local');
        $tenant = Tenant::create(['name' => 'Tarefas', 'status' => 'active']);
        $userA = User::factory()->create(['role' => 'funcionario', 'tenant_id' => $tenant->id]);
        $userB = User::factory()->create(['role' => 'funcionario', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $employeeA = Employee::create(['tenant_id' => $tenant->id, 'user_id' => $userA->id, 'name' => 'A']);
        $task = EmployeeTask::create(['tenant_id' => $tenant->id, 'employee_id' => $employeeA->id, 'title' => 'Tarefa', 'status' => 'pending']);

        $this->actingAs($userB)->getJson('/api/employee-tasks/'.$task->id)->assertForbidden();
        $this->actingAs($userB)->postJson('/api/employee-tasks/'.$task->id.'/comments', ['comment' => 'Sem acesso'])->assertForbidden();
        $this->actingAs($userB)->postJson('/api/employee-tasks/'.$task->id.'/attachments', ['file' => \Illuminate\Http\UploadedFile::fake()->create('x.txt', 1)])->assertForbidden();
        $this->actingAs($userA)->postJson('/api/employee-tasks/'.$task->id.'/comments', ['comment' => 'Atualização'])->assertCreated();
    }

    public function test_task_state_history_and_reopening_are_recorded(): void
    {
        $tenant = Tenant::create(['name' => 'Histórico tarefas', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $task = EmployeeTask::create(['tenant_id' => $tenant->id, 'title' => 'Fluxo', 'status' => 'pending']);
        $this->actingAs($admin)->putJson('/api/employee-tasks/'.$task->id, ['status' => 'in_progress', 'title' => 'Fluxo'])->assertOk();
        $this->actingAs($admin)->putJson('/api/employee-tasks/'.$task->id, ['status' => 'completed', 'title' => 'Fluxo'])->assertOk();
        $this->actingAs($admin)->putJson('/api/employee-tasks/'.$task->id, ['status' => 'in_progress', 'title' => 'Fluxo'])->assertOk();
        $this->assertSame(1, $task->fresh()->reopened_count);
        $this->assertSame(3, EmployeeTaskStatusHistory::where('task_id', $task->id)->count());
    }
}
