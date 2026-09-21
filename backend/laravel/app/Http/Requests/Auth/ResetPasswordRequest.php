<?php

namespace App\Http\Requests\Auth;

use App\Models\SystemSetting;
use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $minLength = max(8, (int) SystemSetting::valueFor('password_min_length', 8));

        return [
            'email' => ['required', 'email', 'max:255'],
            'token' => ['required', 'string'],
            'password' => ['required', 'string', "min:{$minLength}", 'confirmed'],
            'password_confirmation' => ['required', 'string'],
        ];
    }
}
