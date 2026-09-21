<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'super_admin') ?? false;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        $roles = [
            'super_admin',
            'admin',
            'cliente',
            'suporte',
            'financeiro',
            'funcionario',
            'rh',
            'comercial',
            'customer_success',
            'compliance',
        ];

        return [
            'name' => [$required, 'string', 'max:255'],
            'email' => [$required, 'email', 'max:255', Rule::unique('users')->ignore($userId)],
            'password' => [$this->isMethod('post') ? 'required' : 'sometimes', 'string', 'min:6'],
            'role' => [$required, Rule::in($roles)],
            'status' => [$required, Rule::in(['active', 'inactive', 'blocked'])],
        ];
    }
}
