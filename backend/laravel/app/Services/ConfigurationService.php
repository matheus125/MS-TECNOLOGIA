<?php
namespace App\Services;
use App\Models\GlobalSetting;
use App\Models\TenantSetting;
use App\Models\UserSetting;
use App\Models\User;
class ConfigurationService
{
    public function value(string $key, ?User $user = null, mixed $default = null): mixed
    {
        $setting = $user ? UserSetting::where('user_id', $user->id)->where('key', $key)->first() : null;
        $setting ??= $user?->tenant_id ? TenantSetting::where('tenant_id', $user->tenant_id)->where('key', $key)->first() : null;
        $setting ??= GlobalSetting::where('key', $key)->first();
        if (! $setting) return $default;
        return match ($setting->type) { 'integer' => (int) $setting->value, 'decimal' => (float) $setting->value, 'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN), 'json' => json_decode((string) $setting->value, true) ?: $default, default => $setting->value ?? $default };
    }
}
