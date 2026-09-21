<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Settings\CompanySettingsRequest;
use App\Http\Requests\Settings\SettingsRequest;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SettingsController extends ApiController
{
    public function index(Request $request)
    {
        $query = SystemSetting::query()->orderBy('group')->orderBy('key');
        $query->when($request->filled('group'), fn ($query) => $query->where('group', $request->string('group')));

        return $this->ok($query->get()->map(function (SystemSetting $setting) {
            if ($setting->type === 'secret') {
                $setting->value = '';
            }

            return $setting;
        }));
    }

    public function update(SettingsRequest $request)
    {
        $settings = $request->validated('settings');
        $this->assertOfficialHrPolicyComplete($settings);

        foreach ($settings as $setting) {
            if (($setting['type'] ?? null) === 'secret' && blank($setting['value'] ?? null)) {
                continue;
            }

            SystemSetting::upsertValue(
                $setting['key'],
                $setting['value'] ?? null,
                $setting['type'] ?? 'string',
                $setting['group'] ?? 'system',
                $setting['description'] ?? null
            );
        }

        $this->audit($request, 'update_settings', 'system', 'Configurações do sistema atualizadas.');

        return $this->ok(SystemSetting::orderBy('group')->orderBy('key')->get(), 'Configurações atualizadas com sucesso.');
    }

    public function approveHr(Request $request)
    {
        $settings = SystemSetting::where('group', 'hr')->pluck('value', 'key');
        $demoValues = $settings->filter(fn (mixed $value) => is_string($value) && str_contains(mb_strtolower($value), 'demo'));
        abort_if($settings->get('hr_policy_status') === 'pending_demo' || $demoValues->isNotEmpty(), 422, 'Dados DEMO não podem ser aprovados como política oficial.');
        $required = ['hr_jurisdiction', 'hr_accounting_regime', 'hr_weekly_hours', 'hr_vacation_accrual_days', 'hr_overtime_multiplier', 'hr_social_contributions_profile'];
        $missing = collect($required)->filter(fn (string $key) => blank($settings->get($key)))->values()->all();
        abort_if($missing, 422, 'Preencha todos os parâmetros de RH antes de aprovar a política.');
        SystemSetting::upsertValue('hr_policy_status', 'approved', 'string', 'hr', 'Status da aprovação da política de RH.');
        SystemSetting::upsertValue('hr_policy_approved_by', (string) $request->user()->id, 'integer', 'hr', 'Usuário que aprovou a política de RH.');
        SystemSetting::upsertValue('hr_policy_approved_at', now()->toIso8601String(), 'string', 'hr', 'Data/hora da aprovação da política de RH.');
        SystemSetting::upsertValue('hr_policy_approval_notes', (string) $request->input('notes', ''), 'string', 'hr', 'Observações da aprovação da política de RH.');
        $this->audit($request, 'approve_hr_policy', 'hr', 'Política de RH aprovada.');
        return $this->ok($this->groupAsArray('hr'), 'Política de RH aprovada com sucesso.');
    }

    private function assertOfficialHrPolicyComplete(array $settings): void
    {
        $hr = collect($settings)
            ->where('group', 'hr')
            ->mapWithKeys(fn (array $setting) => [$setting['key'] => $setting['value'] ?? null]);

        if ($hr->get('hr_official_calculation_enabled') !== 'true') return;

        $required = [
            'hr_jurisdiction',
            'hr_accounting_regime',
            'hr_weekly_hours',
            'hr_vacation_accrual_days',
            'hr_overtime_multiplier',
            'hr_social_contributions_profile',
        ];

        $missing = collect($required)
            ->filter(fn (string $key) => blank($hr->get($key)))
            ->values()
            ->all();

        abort_if($missing, 422, 'Preencha todos os parâmetros de RH antes de habilitar o cálculo oficial.');
    }

    public function company(Request $request)
    {
        return $this->ok($this->groupAsArray('company'));
    }

    public function updateCompany(CompanySettingsRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('company', 'public');
        }

        unset($data['logo']);

        foreach ($data as $key => $value) {
            SystemSetting::upsertValue($key, $value, 'string', 'company');
        }

        $this->audit($request, 'update_company_settings', 'system', 'Dados da empresa atualizados.');

        return $this->ok($this->groupAsArray('company'), 'Dados da empresa atualizados com sucesso.');
    }

    public function testEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        try {
            $this->applyMailSettings();

            Mail::raw('Teste de email da MS-TECNOLOGIA realizado com sucesso.', function ($message) use ($request): void {
                $message->to($request->string('email'))->subject('Teste de email MS-TECNOLOGIA');
            });

            $this->audit($request, 'test_email', 'system', 'Teste de SMTP executado.');

            return $this->ok(null, 'Email de teste enviado com sucesso.');
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'Não foi possível enviar o email de teste.',
                'errors' => ['mail' => [$exception->getMessage()]],
            ], 422);
        }
    }

    private function groupAsArray(string $group): array
    {
        return SystemSetting::where('group', $group)
            ->get()
            ->mapWithKeys(fn (SystemSetting $setting) => [$setting->key => $setting->value])
            ->all();
    }

    private function applyMailSettings(): void
    {
        $mailHost = SystemSetting::valueFor('mail_host');
        if (! $mailHost) {
            return;
        }

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => $mailHost,
            'mail.mailers.smtp.port' => (int) SystemSetting::valueFor('mail_port', 587),
            'mail.mailers.smtp.username' => SystemSetting::valueFor('mail_username'),
            'mail.mailers.smtp.password' => SystemSetting::valueFor('mail_password'),
            'mail.mailers.smtp.encryption' => SystemSetting::valueFor('mail_encryption', 'tls'),
            'mail.from.address' => SystemSetting::valueFor('mail_from_address', config('mail.from.address')),
            'mail.from.name' => SystemSetting::valueFor('mail_from_name', config('mail.from.name')),
        ]);
    }
}
