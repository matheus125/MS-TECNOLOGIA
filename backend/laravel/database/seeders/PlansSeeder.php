<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlansSeeder extends Seeder
{
    public function run(): void
    {
        Plan::updateOrCreate(['name' => 'Essencial'], [
            'description' => 'Plano inicial para pequenas operações.',
            'price' => 199.90,
            'billing_cycle' => 'monthly',
            'max_users' => 5,
            'max_clients' => 100,
            'max_storage_mb' => 1024,
            'max_tickets_per_month' => 300,
            'features' => ['clients', 'tickets', 'invoices'],
            'status' => 'active',
            'trial_days' => 7,
            'allow_trial' => true,
        ]);

        Plan::updateOrCreate(['name' => 'Profissional'], [
            'description' => 'Plano completo para operação comercial e suporte.',
            'price' => 399.90,
            'billing_cycle' => 'monthly',
            'max_users' => 20,
            'max_clients' => 500,
            'max_storage_mb' => 5120,
            'max_tickets_per_month' => 1500,
            'features' => ['clients', 'tickets', 'invoices', 'contracts', 'reports', 'automation'],
            'status' => 'active',
            'trial_days' => 14,
            'allow_trial' => true,
        ]);
    }
}
