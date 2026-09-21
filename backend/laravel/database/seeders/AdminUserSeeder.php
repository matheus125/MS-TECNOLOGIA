<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate([
            'email' => env('ADMIN_EMAIL', 'admin@mstecnologia.com.br'),
        ], [
            'name' => env('ADMIN_NAME', 'Administrador'),
            'password' => env('ADMIN_PASSWORD', 'change-me-secure-password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        User::updateOrCreate([
            'email' => env('SUPER_ADMIN_EMAIL', 'superadmin@mstecnologia.com.br'),
        ], [
            'name' => env('SUPER_ADMIN_NAME', 'Super Administrador'),
            'password' => env('SUPER_ADMIN_PASSWORD', env('ADMIN_PASSWORD', 'change-me-secure-password')),
            'role' => 'super_admin',
            'status' => 'active',
        ]);
    }
}
