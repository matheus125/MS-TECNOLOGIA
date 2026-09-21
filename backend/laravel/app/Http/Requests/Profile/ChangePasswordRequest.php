<?php

namespace App\Http\Requests\Profile;

use App\Models\SystemSetting;
use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        $minLength = max(8, (int) SystemSetting::valueFor('password_min_length', 8));

        return [
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', "min:{$minLength}", 'confirmed'],
            'new_password_confirmation' => ['required', 'string'],
        ];
    }
}
