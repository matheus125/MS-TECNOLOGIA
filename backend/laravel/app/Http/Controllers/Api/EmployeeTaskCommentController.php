<?php

namespace App\Http\Controllers\Api;

use App\Models\EmployeeTaskComment;
use App\Models\Employee;
use App\Models\EmployeeTask;
use Illuminate\Http\Request;

class EmployeeTaskCommentController extends ApiController
{
    public function store(Request $request, int $id)
    {
        abort_unless($request->user()->hasRole('admin', 'funcionario'), 403, 'Acesso não autorizado.');
        $task = EmployeeTask::findOrFail($id);
        if ($request->user()->role === 'funcionario') abort_unless(Employee::where('user_id', $request->user()->id)->whereKey($task->employee_id)->exists(), 403, 'Acesso não autorizado.');
        $data = $request->validate(['comment' => ['required', 'string']]);

        return $this->created(EmployeeTaskComment::create([
            'task_id' => $id,
            'user_id' => $request->user()->id,
            'comment' => $data['comment'],
        ]));
    }
}
