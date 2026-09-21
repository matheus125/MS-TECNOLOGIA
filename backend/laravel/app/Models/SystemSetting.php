<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

#[Fillable(['key', 'value', 'type', 'group', 'description'])]
class SystemSetting extends Model
{
    public static function valueFor(string $key, mixed $default = null): mixed
    {
        $setting = null;
        if (auth()->check()) {
            $setting = UserSetting::where('user_id', auth()->id())->where('key', $key)->first();
        }
        if (! $setting && app()->bound('currentTenantId') && app('currentTenantId')) {
            $setting = TenantSetting::where('tenant_id', app('currentTenantId'))->where('key', $key)->first();
        }
        $setting ??= self::where('key', $key)->first();

        if (! $setting) {
            return $default;
        }

        return match ($setting->type) {
            'integer' => (int) $setting->value,
            'decimal' => (float) $setting->value,
            'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode((string) $setting->value, true) ?: $default,
            'secret' => self::decryptSecret($setting->value, $default),
            default => $setting->value ?? $default,
        };
    }

    public static function upsertValue(string $key, mixed $value, string $type = 'string', string $group = 'system', ?string $description = null): self
    {
        return self::updateOrCreate(['key' => $key], [
            'value' => $type === 'secret' && filled($value)
                ? Crypt::encryptString((string) $value)
                : (is_array($value) ? json_encode($value) : $value),
            'type' => $type,
            'group' => $group,
            'description' => $description,
        ]);
    }

    private static function decryptSecret(?string $value, mixed $default = null): mixed
    {
        if (! filled($value)) {
            return $default;
        }

        try {
            return Crypt::decryptString($value);
        } catch (\Throwable) {
            return $value;
        }
    }
}
