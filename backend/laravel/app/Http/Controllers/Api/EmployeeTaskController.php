<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\EmployeeTask\EmployeeTaskRequest;
use App\Models\Employee;
use App\Models\EmployeeTask;
use App\Models\User;
use App\Models\EmployeeTaskStatusHistory;
use App\Services\NotificationService;
use App\Services\StatusTransitionService;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EmployeeTaskController extends ApiController
{
    public function index(Request $request)
    {
        $query = EmployeeTask::query()->with(['employee', 'creator'])->latest();

        if ($request->user()->role === 'funcionario') {
            $employeeIds = Employee::where('user_id', $request->user()->id)->pluck('id');
            $query->whereIn('employee_id', $employeeIds);
        }

        $query->when($request->filled('q'), function ($query) use ($request): void {
            $term = '%'.$request->string('q')->toString().'%';
            $query->where(fn ($query) => $query->where('title', 'like', $term)->orWhere('description', 'like', $term));
        });
        $query->when($request->filled('employee_id'), fn ($query) => $query->where('employee_id', $request->integer('employee_id')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('priority'), fn ($query) => $query->where('priority', $request->string('priority')));
        $query->when($request->boolean('overdue'), fn ($query) => $query->whereDate('due_date', '<', now())->whereNotIn('status', ['completed', 'cancelled']));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(EmployeeTaskRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;
        $task = DB::transaction(function () use ($data, $request): EmployeeTask {
            $task = EmployeeTask::create([...$data, 'status' => $data['status'] ?? 'pending']);
            $this->history($task, null, $task->status, $request);
            return $task;
        });

        Log::info('Tarefa criada.', ['task_id' => $task->id, 'user_id' => $request->user()->id]);
        $this->audit($request, 'create_task', 'employee_tasks', "Tarefa {$task->title} criada.");

        if ($task->employee?->user_id) {
            $user = User::find($task->employee->user_id);

            if ($user) {
                app(NotificationService::class)->notifyUser(
                    $user,
                    'Nova tarefa',
                    "A tarefa {$task->title} foi atribuída a você.",
                    'task',
                    'employee_tasks',
                    $task,
                );
            }
        }

        return $this->created($task);
    }

    public function show(Request $request, EmployeeTask $employeeTask)
    {
        $this->authorizeTask($request, $employeeTask);

        return $this->ok($employeeTask->load(['employee', 'creator']));
    }

    public function update(EmployeeTaskRequest $request, EmployeeTask $employeeTask)
    {
        $this->authorizeTask($request, $employeeTask);
        $data = $request->validated();
        $before = $employeeTask->status;
        DB::transaction(function () use ($employeeTask, $data, $request): void {
            $locked = EmployeeTask::lockForUpdate()->findOrFail($employeeTask->id);
            $oldStatus = $locked->status;
            if (isset($data['status'])) app(StatusTransitionService::class)->assert('employee_task', $locked->status, $data['status']);
            $newStatus = $data['status'] ?? $locked->status;
            if ($newStatus === 'in_progress' && ! $locked->started_at) $data['started_at'] = now();
            if ($newStatus === 'completed') $data['completed_at'] = now();
            if ($newStatus === 'in_progress' && $locked->status === 'completed') $data['reopened_count'] = (int) $locked->reopened_count + 1;
            $locked->update($data);
            if ($newStatus !== $oldStatus) $this->history($locked, $oldStatus, $newStatus, $request, $data['blocked_reason'] ?? null);
        });
        $employeeTask->refresh();

        if ($before !== $employeeTask->status) {
            Log::info('Status de tarefa alterado.', [
                'task_id' => $employeeTask->id,
                'from' => $before,
                'to' => $employeeTask->status,
                'user_id' => $request->user()->id,
            ]);
            if ($employeeTask->status === 'completed') {
                $this->audit($request, 'complete_task', 'employee_tasks', "Tarefa {$employeeTask->id} concluída.");
                app(NotificationService::class)->notifyRoles(
                    ['admin', 'rh'],
                    'Tarefa concluída',
                    "A tarefa {$employeeTask->title} foi concluída.",
                    'task',
                    'employee_tasks',
                    $employeeTask,
                );
            }
        }

        return $this->ok($employeeTask, 'Tarefa atualizada com sucesso.');
    }

    private function authorizeTask(Request $request, EmployeeTask $task): void
    {
        if ($request->user()->role !== 'funcionario') {
            return;
        }

        $employeeIds = Employee::where('user_id', $request->user()->id)->pluck('id');
        abort_if(! $employeeIds->contains($task->employee_id), 403, 'Acesso não autorizado.');
    }

    private function history(EmployeeTask $task, ?string $from, string $to, Request $request, ?string $reason = null): void
    {
        EmployeeTaskStatusHistory::create(['tenant_id' => $task->tenant_id, 'task_id' => $task->id, 'from_status' => $from, 'to_status' => $to, 'changed_by' => $request->user()->id, 'reason' => $reason]);
    }
}
