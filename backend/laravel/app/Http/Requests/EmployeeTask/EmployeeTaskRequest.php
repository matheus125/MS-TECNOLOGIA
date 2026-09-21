<?php

namespace App\Http\Requests\EmployeeTask;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'funcionario') ?? false;
    }

    public function rules(): array
    {
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'employee_id' => [$required, 'exists:employees,id'],
            'title' => [$required, 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => [$this->isMethod('post') ? 'nullable' : 'sometimes', Rule::in(['draft', 'pending', 'in_progress', 'blocked', 'waiting_third_party', 'completed', 'cancelled'])],
            'priority' => [$this->isMethod('post') ? 'nullable' : 'sometimes', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'due_date' => ['nullable', 'date'],
            'blocked_reason' => ['nullable', 'string'],
        ];
    }
}
