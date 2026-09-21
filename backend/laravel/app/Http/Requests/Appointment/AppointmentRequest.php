<?php

namespace App\Http\Requests\Appointment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'suporte') ?? false;
    }

    public function rules(): array
    {
        return [
            'client_id' => ['nullable', 'exists:clients,id'],
            'employee_id' => ['nullable', 'exists:employees,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', Rule::in(['meeting', 'technical_visit', 'remote_support', 'delivery', 'installation', 'maintenance', 'training', 'internal'])],
            'modality' => ['nullable', Rule::in(['onsite', 'remote', 'hybrid'])],
            'status' => ['nullable', Rule::in(['scheduled', 'in_progress', 'completed', 'cancelled', 'missed'])],
            'scheduled_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:scheduled_at'],
            'timezone' => ['nullable', 'timezone'],
            'ticket_id' => ['nullable', 'exists:support_tickets,id'],
            'service_order_id' => ['nullable', 'exists:service_orders,id'],
            'service_project_id' => ['nullable', 'exists:service_projects,id'],
            'started_at' => ['nullable', 'date'],
            'finished_at' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
        ];
    }
}
