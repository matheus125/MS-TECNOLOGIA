<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ServiceRating;
use App\Models\SupportQueue;
use App\Models\SupportTicket;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupportWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_get_does_not_mutate_sla_and_enqueue_is_created(): void
    {
        $tenant = Tenant::create(['name' => 'Suporte', 'status' => 'active']);
        $admin = User::factory()->create(['role' => 'admin', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $created = $this->actingAs($admin)->postJson('/api/support-tickets', [
            'title' => 'Falha de acesso', 'description' => 'Não consigo entrar', 'priority' => 'high',
        ])->assertCreated()->json('data');

        $this->assertStringStartsWith('CH-', $created['number']);
        $this->assertSame(1, SupportQueue::where('ticket_id', $created['id'])->count());
        $before = SupportTicket::find($created['id'])->sla_status;
        $this->actingAs($admin)->getJson('/api/support-tickets')->assertOk();
        $this->assertSame($before, SupportTicket::find($created['id'])->sla_status);
    }

    public function test_queue_start_and_finish_are_idempotency_safe(): void
    {
        $tenant = Tenant::create(['name' => 'Fila', 'status' => 'active']);
        $agent = User::factory()->create(['role' => 'suporte', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $ticket = SupportTicket::create(['tenant_id' => $tenant->id, 'title' => 'Fila', 'description' => 'Teste', 'status' => 'open']);
        $queue = SupportQueue::create(['tenant_id' => $tenant->id, 'ticket_id' => $ticket->id, 'status' => 'waiting', 'priority' => 'medium', 'position' => 1]);

        $this->actingAs($agent)->postJson('/api/support-queue/'.$queue->id.'/start')->assertOk();
        $this->actingAs($agent)->postJson('/api/support-queue/'.$queue->id.'/start')->assertStatus(422);
        $this->actingAs($agent)->postJson('/api/support-queue/'.$queue->id.'/finish')->assertOk();
        $this->actingAs($agent)->postJson('/api/support-queue/'.$queue->id.'/finish')->assertStatus(422);
    }

    public function test_client_can_rate_an_attendance_only_once_and_cannot_rate_other_client_ticket(): void
    {
        $tenant = Tenant::create(['name' => 'Avaliação', 'status' => 'active']);
        $user = User::factory()->create(['role' => 'cliente', 'tenant_id' => $tenant->id]);
        $other = User::factory()->create(['role' => 'cliente', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $client = Client::create(['tenant_id' => $tenant->id, 'user_id' => $user->id, 'name' => 'Cliente']);
        $otherClient = Client::create(['tenant_id' => $tenant->id, 'user_id' => $other->id, 'name' => 'Outro']);
        $ticket = SupportTicket::create(['tenant_id' => $tenant->id, 'client_id' => $client->id, 'title' => 'Atendimento', 'description' => 'Teste', 'status' => 'resolved']);
        $otherTicket = SupportTicket::create(['tenant_id' => $tenant->id, 'client_id' => $otherClient->id, 'title' => 'Outro', 'description' => 'Teste', 'status' => 'resolved']);

        $this->actingAs($user)->postJson('/api/service-ratings', ['ticket_id' => $ticket->id, 'rating' => 5])->assertCreated();
        $this->actingAs($user)->postJson('/api/service-ratings', ['ticket_id' => $ticket->id, 'rating' => 4])->assertStatus(422);
        $this->actingAs($user)->postJson('/api/service-ratings', ['ticket_id' => $otherTicket->id, 'rating' => 5])->assertForbidden();
        $this->assertSame(1, ServiceRating::count());
    }
}
