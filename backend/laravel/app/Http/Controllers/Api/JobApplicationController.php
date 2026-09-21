<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\JobApplication\JobApplicationRequest;
use App\Models\JobApplication;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JobApplicationController extends ApiController
{
    public function index(Request $request)
    {
        $query = JobApplication::query()->with('reviewer')->latest();
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('position'), fn ($query) => $query->where('position', 'like', '%'.$request->string('position').'%'));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function show(JobApplication $jobApplication)
    {
        return $this->ok($jobApplication->load('reviewer'));
    }

    public function update(JobApplicationRequest $request, JobApplication $jobApplication)
    {
        $jobApplication->update([
            ...$request->validated(),
            'reviewed_by' => $request->user()->id,
        ]);
        $this->audit($request, 'update_job_application', 'hr', "Candidatura {$jobApplication->id} atualizada.");

        return $this->ok($jobApplication, 'Candidatura atualizada.');
    }

    public function downloadResume(Request $request, JobApplication $jobApplication)
    {
        abort_unless($request->user()->hasRole('admin', 'rh'), 403, 'Acesso não autorizado.');
        abort_unless($jobApplication->resume_path && Storage::disk('local')->exists($jobApplication->resume_path), 404, 'Currículo não encontrado.');
        $this->audit($request, 'download_resume', 'hr', "Currículo da candidatura {$jobApplication->id} baixado.");

        return Storage::disk('local')->download($jobApplication->resume_path);
    }

    public function hire(Request $request, JobApplication $jobApplication)
    {
        abort_unless($request->user()->hasRole('admin', 'rh'), 403, 'Acesso não autorizado.');
        $data = $request->validate(['user_id' => ['nullable', 'exists:users,id']]);
        $employee = DB::transaction(function () use ($jobApplication, $data): Employee {
            $application = JobApplication::query()->lockForUpdate()->findOrFail($jobApplication->id);
            if ($application->employee_id) return Employee::findOrFail($application->employee_id);
            $year = now()->format('Y');
            $next = Employee::withoutGlobalScopes()->where('employee_code', 'like', 'FUN-'.$year.'-%')->count() + 1;
            $employee = Employee::create([
                'tenant_id' => $application->tenant_id,
                'user_id' => $data['user_id'] ?? null,
                'employee_code' => 'FUN-'.$year.'-'.str_pad((string) $next, 4, '0', STR_PAD_LEFT),
                'name' => $application->name,
                'email' => $application->email,
                'phone' => $application->phone,
                'position' => $application->position,
                'status' => 'active',
                'admission_date' => today(),
            ]);
            $application->update(['employee_id' => $employee->id, 'status' => 'approved']);
            return $employee;
        });
        return $this->created($employee, 'Candidato admitido como funcionário.');
    }
}
