<?php

namespace App\Http\Requests\ServiceOrder;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'suporte') ?? false;
    }

    public function rules(): array
    {
        return [
            'client_id' => ['required_without:ticket_id', 'exists:clients,id'],
            'service_project_id' => ['nullable', 'exists:services_projects,id'],
            'ticket_id' => ['nullable', 'exists:support_tickets,id'],
            'employee_id' => ['nullable', 'exists:employees,id'],
            'equipment_id' => ['nullable', 'exists:client_equipments,id'],
            'number' => ['nullable', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'diagnosis' => ['nullable', 'string'],
            'execution_description' => ['nullable', 'string'],
            'service_type' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', Rule::in(['open', 'scheduled', 'in_progress', 'completed', 'accepted', 'cancelled'])],
            'scheduled_at' => ['nullable', 'date'],
            'technical_report' => ['nullable', 'string'],
        ];
    }
}
