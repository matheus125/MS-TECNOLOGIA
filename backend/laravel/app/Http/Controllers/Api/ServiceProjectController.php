<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ServiceProject\ServiceProjectRequest;
use App\Models\Client;
use App\Models\Employee;
use App\Models\OperationalStatusHistory;
use App\Models\ServiceProject;
use App\Services\StatusTransitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceProjectController extends ApiController
{
    public function index(Request $request)
    {
        $query = ServiceProject::query()->with(['client', 'responsibleEmployee'])->latest();

        if ($request->user()->role === 'cliente') {
            $query->whereIn('client_id', Client::where('user_id', $request->user()->id)->pluck('id'));
        }

        if ($request->user()->role === 'funcionario') {
            $query->whereIn('responsible_employee_id', Employee::where('user_id', $request->user()->id)->pluck('id'));
        }

        $query->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q').'%'));
        $query->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->integer('client_id')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')));
        $query->when($request->filled('responsible_employee_id'), fn ($query) => $query->where('responsible_employee_id', $request->integer('responsible_employee_id')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(ServiceProjectRequest $request)
    {
        $data = $request->validated();
        $project = DB::transaction(function () use ($data, $request): ServiceProject {
            $project = ServiceProject::create([...$data, 'status' => $data['status'] ?? 'planned']);
            $this->recordStatus($request, $project, null, $project->status);

            return $project;
        });
        $this->audit($request, 'create_service_project', 'service_projects', "Projeto {$project->title} criado.");

        return $this->created($project->load(['client', 'responsibleEmployee']));
    }

    public function show(Request $request, ServiceProject $serviceProject)
    {
        $this->authorizeProject($request, $serviceProject);

        return $this->ok($serviceProject->load(['client', 'responsibleEmployee', 'contracts']));
    }

    public function update(ServiceProjectRequest $request, ServiceProject $serviceProject)
    {
        $this->authorizeProject($request, $serviceProject);
        $data = $request->validated();
        DB::transaction(function () use ($serviceProject, $data, $request): void {
            $locked = ServiceProject::query()->lockForUpdate()->findOrFail($serviceProject->id);
            $oldStatus = $locked->status;
            if (isset($data['status'])) {
                app(StatusTransitionService::class)->assert('service_project', $oldStatus, $data['status']);
            }
            $locked->update($data);
            if (isset($data['status']) && $data['status'] !== $oldStatus) {
                $this->recordStatus($request, $locked, $oldStatus, $data['status']);
            }
        });
        $this->audit($request, 'update_service_project', 'service_projects', "Projeto {$serviceProject->id} atualizado.");

        return $this->ok($serviceProject->load(['client', 'responsibleEmployee']), 'Projeto atualizado com sucesso.');
    }

    public function destroy(Request $request, ServiceProject $serviceProject)
    {
        abort_unless($request->user()->hasRole('admin'), 403, 'Acesso não autorizado.');

        DB::transaction(function () use ($serviceProject, $request): void {
            $locked = ServiceProject::query()->lockForUpdate()->findOrFail($serviceProject->id);
            app(StatusTransitionService::class)->assert('service_project', $locked->status, 'cancelled');
            $oldStatus = $locked->status;
            $locked->update(['status' => 'cancelled']);
            $this->recordStatus($request, $locked, $oldStatus, 'cancelled');
        });
        $this->audit($request, 'cancel_service_project', 'service_projects', "Projeto {$serviceProject->id} cancelado.");

        return $this->ok($serviceProject, 'Projeto cancelado com sucesso.');
    }

    private function authorizeProject(Request $request, ServiceProject $project): void
    {
        if ($request->user()->role === 'cliente') {
            abort_if(! Client::where('user_id', $request->user()->id)->whereKey($project->client_id)->exists(), 403, 'Acesso não autorizado.');
        }

        if ($request->user()->role === 'funcionario') {
            abort_if(! Employee::where('user_id', $request->user()->id)->whereKey($project->responsible_employee_id)->exists(), 403, 'Acesso não autorizado.');
        }
    }

    private function recordStatus(Request $request, ServiceProject $project, ?string $from, string $to): void
    {
        OperationalStatusHistory::create([
            'tenant_id' => $project->tenant_id,
            'entity_type' => 'service_project',
            'entity_id' => $project->id,
            'old_status' => $from,
            'new_status' => $to,
            'changed_by' => $request->user()->id,
        ]);
    }
}
