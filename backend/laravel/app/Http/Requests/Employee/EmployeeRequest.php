<?php

namespace App\Http\Requests\Employee;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'rh') || ($this->user()?->hasRole('funcionario') && $this->isMethod('get'));
    }

    public function rules(): array
    {
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'user_id' => ['nullable', 'exists:users,id'],
            'name' => [$required, 'string', 'max:255'],
            'document' => ['nullable', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'position' => ['nullable', 'string', 'max:120'],
            'department' => ['nullable', 'string', 'max:120'],
            'admission_date' => ['nullable', 'date'],
            'status' => [$this->isMethod('post') ? 'nullable' : 'sometimes', Rule::in(['active', 'inactive', 'blocked'])],
        ];
    }
}
