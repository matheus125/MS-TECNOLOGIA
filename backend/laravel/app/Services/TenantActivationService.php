<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\TenantRegistration;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TenantActivationService
{
    public function activate(TenantRegistration $registration): array
    {
        return DB::transaction(function () use ($registration) {
            $registration = TenantRegistration::query()->lockForUpdate()->findOrFail($registration->id);
            if ($registration->activated_tenant_id) {
                return [
                    'tenant' => Tenant::findOrFail($registration->activated_tenant_id),
                    'admin' => User::findOrFail($registration->activated_admin_id),
                    'subscription' => Subscription::where('tenant_id', $registration->activated_tenant_id)->latest()->firstOrFail(),
                    'password' => null,
                    'already_active' => true,
                ];
            }
            abort_if(! in_array($registration->status, ['approved', 'paid'], true), 422, 'Cadastro ainda não está aprovado para ativação.');
            $plan = Plan::findOrFail($registration->selected_plan_id);
            abort_if($plan->status !== 'active', 422, 'O plano selecionado não está ativo.');
            $password = Str::password(14);

            $tenant = Tenant::create([
                'name' => $registration->company_name,
                'document' => $registration->document,
                'domain' => null,
                'status' => 'active',
            ]);

            $admin = User::create([
                'tenant_id' => $tenant->id,
                'name' => $registration->responsible_name,
                'email' => $registration->responsible_email,
                'password' => $password,
                'role' => 'admin',
                'status' => 'active',
            ]);

            $trialEndsAt = $plan->allow_trial && $plan->trial_days > 0
                ? now()->addDays($plan->trial_days)
                : null;

            $subscription = Subscription::create([
                'tenant_id' => $tenant->id,
                'plan_id' => $plan->id,
                'status' => $trialEndsAt ? 'trial' : 'active',
                'started_at' => now(),
                'renewal_at' => $trialEndsAt?->toDateString() ?? now()->addMonth()->toDateString(),
                'trial_ends_at' => $trialEndsAt,
            ]);

            $registration->update([
                'status' => 'converted',
                'approved_at' => $registration->approved_at ?? now(),
                'activated_tenant_id' => $tenant->id,
                'activated_admin_id' => $admin->id,
                'activated_at' => now(),
            ]);

            return compact('tenant', 'admin', 'subscription', 'password') + ['already_active' => false];
        });
    }
}
