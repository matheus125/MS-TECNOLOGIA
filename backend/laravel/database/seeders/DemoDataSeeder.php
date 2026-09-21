<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Employee;
use App\Models\EmployeeTask;
use App\Models\Invoice;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal() && ! env('SEED_DEMO_DATA', false)) {
            return;
        }

        $admin = User::firstWhere('role', 'admin');

        $cliente = User::updateOrCreate(['email' => 'cliente@email.com'], [
            'name' => 'Cliente Teste',
            'password' => 'password',
            'role' => 'cliente',
            'status' => 'active',
        ]);

        User::updateOrCreate(['email' => 'suporte@email.com'], [
            'name' => 'Suporte Teste',
            'password' => 'password',
            'role' => 'suporte',
            'status' => 'active',
        ]);

        User::updateOrCreate(['email' => 'financeiro@email.com'], [
            'name' => 'Financeiro Teste',
            'password' => 'password',
            'role' => 'financeiro',
            'status' => 'active',
        ]);

        User::updateOrCreate(['email' => 'rh@email.com'], [
            'name' => 'RH Teste',
            'password' => 'password',
            'role' => 'rh',
            'status' => 'active',
        ]);

        User::updateOrCreate(['email' => 'comercial@email.com'], [
            'name' => 'Comercial Teste',
            'password' => 'password',
            'role' => 'comercial',
            'status' => 'active',
        ]);

        User::updateOrCreate(['email' => 'cs@email.com'], [
            'name' => 'Customer Success Teste',
            'password' => 'password',
            'role' => 'customer_success',
            'status' => 'active',
        ]);

        User::updateOrCreate(['email' => 'compliance@email.com'], [
            'name' => 'Compliance Teste',
            'password' => 'password',
            'role' => 'compliance',
            'status' => 'active',
        ]);

        $funcionario = User::updateOrCreate(['email' => 'funcionario@email.com'], [
            'name' => 'Funcionário Teste',
            'password' => 'password',
            'role' => 'funcionario',
            'status' => 'active',
        ]);

        $client = Client::firstOrCreate(['user_id' => $cliente->id], [
            'name' => $cliente->name,
            'email' => $cliente->email,
            'phone' => '(92) 99999-0000',
            'company_name' => 'Cliente Teste Ltda',
            'city' => 'Manaus',
            'state' => 'AM',
            'status' => 'active',
        ]);

        $employee = Employee::firstOrCreate(['user_id' => $funcionario->id], [
            'name' => $funcionario->name,
            'email' => $funcionario->email,
            'position' => 'Analista',
            'department' => 'Operações',
            'admission_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        SupportTicket::firstOrCreate(['title' => 'Chamado inicial de exemplo'], [
            'client_id' => $client->id,
            'user_id' => $cliente->id,
            'assigned_to' => $funcionario->id,
            'description' => 'Chamado criado para validar o fluxo inicial.',
            'priority' => 'medium',
            'status' => 'open',
            'category' => 'Geral',
            'opened_at' => now(),
        ]);

        Invoice::firstOrCreate(['number' => 'FAT-0001'], [
            'client_id' => $client->id,
            'description' => 'Fatura inicial de exemplo',
            'amount' => 299.90,
            'due_date' => now()->addDays(10)->toDateString(),
            'status' => 'pending',
        ]);

        EmployeeTask::firstOrCreate(['title' => 'Tarefa inicial de exemplo'], [
            'employee_id' => $employee->id,
            'description' => 'Tarefa criada para validar o fluxo de funcionários.',
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => now()->addDays(7)->toDateString(),
            'created_by' => $admin?->id,
        ]);
    }
}
