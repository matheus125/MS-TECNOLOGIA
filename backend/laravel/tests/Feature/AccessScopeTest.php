<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Employee;
use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_cannot_receive_internal_ticket_messages(): void
    {
        $user = User::factory()->create(['role' => 'cliente']);
        $client = Client::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ]);
        $ticket = SupportTicket::create([
            'client_id' => $client->id,
            'user_id' => $user->id,
            'title' => 'Acesso ao portal',
            'description' => 'Solicitação do cliente',
            'status' => 'open',
        ]);
        SupportTicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'message' => 'Mensagem pública',
            'is_internal' => false,
        ]);
        SupportTicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'message' => 'Nota interna confidencial',
            'is_internal' => true,
        ]);

        $response = $this->actingAs($user)->getJson("/api/support-tickets/{$ticket->id}");

        $response
            ->assertOk()
            ->assertJsonPath('data.messages.0.message', 'Mensagem pública')
            ->assertJsonMissing(['message' => 'Nota interna confidencial']);
    }

    public function test_employee_can_only_register_time_for_themselves(): void
    {
        $user = User::factory()->create(['role' => 'funcionario']);
        $ownEmployee = Employee::create(['user_id' => $user->id, 'name' => $user->name]);
        $otherEmployee = Employee::create(['name' => 'Outro funcionário']);

        $this->actingAs($user)
            ->postJson('/api/time-entries', [
                'employee_id' => $otherEmployee->id,
                'type' => 'check_in',
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->postJson('/api/time-entries', [
                'employee_id' => $ownEmployee->id,
                'type' => 'check_in',
            ])
            ->assertCreated();
    }
}
