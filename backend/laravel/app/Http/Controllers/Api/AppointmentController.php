<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Appointment\AppointmentRequest;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Employee;
use App\Models\AppointmentHistory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Services\StatusTransitionService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class AppointmentController extends ApiController
{
    public function index(Request $request)
    {
        $query = Appointment::query()->with(['client.user', 'employee.user'])->latest('scheduled_at');
        $this->scopeByRole($request, $query);

        $query->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->integer('client_id')));
        $query->when($request->filled('employee_id'), fn ($query) => $query->where('employee_id', $request->integer('employee_id')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')));
        $query->when($request->filled('date_from'), fn ($query) => $query->whereDate('scheduled_at', '>=', $request->date('date_from')));
        $query->when($request->filled('date_to'), fn ($query) => $query->whereDate('scheduled_at', '<=', $request->date('date_to')));

        return $this->ok($query->paginate($request->integer('per_page', 20)));
    }

    public function store(AppointmentRequest $request)
    {
        $data = $request->validated();
        if ($request->user()->role === 'cliente') {
            $data['client_id'] = Client::where('user_id', $request->user()->id)->value('id');
            abort_unless($data['client_id'], 403, 'Cliente não vinculado.');
        }
        $data = $this->normalizeTimes($data);
        $appointment = DB::transaction(function () use ($data, $request): Appointment {
            $this->assertNoConflict($data);
            $appointment = Appointment::create([...$data, 'created_by' => $request->user()->id, 'status' => $data['status'] ?? 'scheduled']);
            $this->history($appointment, 'created', null, $appointment->toArray(), $request);
            return $appointment;
        });

        $this->notifyPeople($appointment);
        $this->audit($request, 'create_appointment', 'appointments', "Agendamento {$appointment->title} criado.");

        return $this->created($appointment->load(['client', 'employee']));
    }

    public function show(Request $request, Appointment $appointment)
    {
        abort_unless($this->canView($request, $appointment), 403, 'Acesso não autorizado.');

        return $this->ok($appointment->load(['client', 'employee', 'creator']));
    }

    public function update(AppointmentRequest $request, Appointment $appointment)
    {
        abort_unless($this->canView($request, $appointment) && ! $request->user()->hasRole('cliente'), 403, 'Acesso não autorizado.');
        $data = $this->normalizeTimes($request->validated(), $appointment);
        $old = $appointment->toArray();
        DB::transaction(function () use ($appointment, $data, $request, $old): void {
            $locked = Appointment::lockForUpdate()->findOrFail($appointment->id);
            if (isset($data['status'])) app(StatusTransitionService::class)->assert('appointment', $locked->status, $data['status']);
            $this->assertNoConflict($data, $locked->id);
            $locked->update($data);
            if (($old['scheduled_at'] ?? null) !== ($locked->scheduled_at?->toISOString()) || ($old['ends_at'] ?? null) !== ($locked->ends_at?->toISOString())) {
                $this->history($locked, 'rescheduled', $old, $locked->fresh()->toArray(), $request);
            }
        });
        $appointment->refresh();
        $this->audit($request, 'update_appointment', 'appointments', "Agendamento {$appointment->id} atualizado.");

        return $this->ok($appointment->load(['client', 'employee']), 'Agendamento atualizado.');
    }

    public function destroy(Request $request, Appointment $appointment)
    {
        abort_unless($request->user()->hasRole('admin', 'suporte'), 403, 'Acesso não autorizado.');
        $data = $request->validate(['reason' => ['required', 'string', 'max:255']]);
        abort_if($appointment->status === 'cancelled', 422, 'Agendamento já cancelado.');
        $old = $appointment->toArray();
        $appointment->update(['status' => 'cancelled', 'cancellation_reason' => $data['reason']]);
        $this->history($appointment, 'cancelled', $old, $appointment->fresh()->toArray(), $request, $data['reason']);

        return $this->ok($appointment, 'Agendamento cancelado.');
    }

    private function scopeByRole(Request $request, $query): void
    {
        if ($request->user()->role === 'cliente') {
            $query->whereIn('client_id', Client::where('user_id', $request->user()->id)->pluck('id'));
        }

        if ($request->user()->role === 'funcionario') {
            $query->whereIn('employee_id', Employee::where('user_id', $request->user()->id)->pluck('id'));
        }
    }

    private function canView(Request $request, Appointment $appointment): bool
    {
        if ($request->user()->hasRole('admin', 'suporte')) {
            return true;
        }

        if ($request->user()->role === 'cliente') {
            return Client::where('user_id', $request->user()->id)->whereKey($appointment->client_id)->exists();
        }

        return Employee::where('user_id', $request->user()->id)->whereKey($appointment->employee_id)->exists();
    }

    private function notifyPeople(Appointment $appointment): void
    {
        $appointment->loadMissing(['client.user', 'employee.user']);

        foreach ([$appointment->client?->user, $appointment->employee?->user] as $user) {
            if ($user) {
                app(NotificationService::class)->notifyUser(
                    $user,
                    'Novo agendamento',
                    "Agendamento {$appointment->title} marcado para {$appointment->scheduled_at?->format('d/m/Y H:i')}.",
                    'info',
                    'appointments',
                    $appointment,
                );
            }
        }
    }

    private function normalizeTimes(array $data, ?Appointment $existing = null): array
    {
        $timezone = $data['timezone'] ?? $existing?->timezone ?? config('app.timezone', 'America/Manaus');
        if (isset($data['scheduled_at'])) $data['scheduled_at'] = Carbon::parse($data['scheduled_at'])->setTimezone($timezone);
        if (isset($data['ends_at'])) $data['ends_at'] = Carbon::parse($data['ends_at'])->setTimezone($timezone);
        if (isset($data['scheduled_at']) && ! isset($data['ends_at'])) $data['ends_at'] = Carbon::parse($data['scheduled_at'])->addHour();
        $data['timezone'] = $timezone;
        return $data;
    }

    private function assertNoConflict(array $data, ?int $ignoreId = null): void
    {
        if (empty($data['employee_id']) || empty($data['scheduled_at'])) return;
        $start = Carbon::parse($data['scheduled_at']);
        $end = Carbon::parse($data['ends_at'] ?? $start->copy()->addHour());
        $conflict = Appointment::where('employee_id', $data['employee_id'])->whereNotIn('status', ['cancelled', 'missed'])
            ->when($ignoreId, fn ($query) => $query->where('id', '<>', $ignoreId))
            ->where('scheduled_at', '<', $end)->where('ends_at', '>', $start)->exists();
        abort_if($conflict, 422, 'Funcionário já possui agendamento neste intervalo.');
    }

    private function history(Appointment $appointment, string $action, ?array $old, array $new, Request $request, ?string $reason = null): void
    {
        AppointmentHistory::create(['tenant_id' => $appointment->tenant_id, 'appointment_id' => $appointment->id, 'action' => $action, 'old_data' => $old, 'new_data' => $new, 'reason' => $reason, 'changed_by' => $request->user()->id]);
    }
}
