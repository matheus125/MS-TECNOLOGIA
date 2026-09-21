<?php

namespace App\Services;

use App\Models\SystemSetting;
use Illuminate\Validation\Rules\Password;

class PasswordPolicyService
{
    public function rules(): array
    {
        $rule = Password::min((int) SystemSetting::valueFor('password_min_length', 8));

        if (SystemSetting::valueFor('password_require_uppercase', false) || SystemSetting::valueFor('password_require_lowercase', false)) {
            $rule = $rule->mixedCase();
        }

        if (SystemSetting::valueFor('password_require_number', false)) {
            $rule = $rule->numbers();
        }

        if (SystemSetting::valueFor('password_require_symbol', false)) {
            $rule = $rule->symbols();
        }

        return ['required', 'confirmed', $rule];
    }
}
