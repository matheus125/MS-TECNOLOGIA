<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        // Roles are stored directly on users in this phase:
        // super_admin, admin, cliente, suporte, financeiro, funcionario.
    }
}
