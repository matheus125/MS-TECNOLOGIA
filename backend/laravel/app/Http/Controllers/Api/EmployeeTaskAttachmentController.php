<?php

namespace App\Http\Controllers\Api;

use App\Models\EmployeeTaskAttachment;
use App\Models\Employee;
use App\Models\EmployeeTask;
use Illuminate\Http\Request;

class EmployeeTaskAttachmentController extends ApiController
{
    public function store(Request $request, int $id)
    {
        abort_unless($request->user()->hasRole('admin', 'funcionario'), 403, 'Acesso não autorizado.');
        $task = EmployeeTask::findOrFail($id);
        if ($request->user()->role === 'funcionario') abort_unless(Employee::where('user_id', $request->user()->id)->whereKey($task->employee_id)->exists(), 403, 'Acesso não autorizado.');
        $request->validate(['file' => ['required', 'file', 'max:10240']]);
        $file = $request->file('file');
        $path = $file->store('employee-task-attachments', 'local');

        return $this->created(EmployeeTaskAttachment::create([
            'tenant_id' => $task->tenant_id,
            'task_id' => $id,
            'uploaded_by' => $request->user()->id,
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'file_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
        ]));
    }
}
