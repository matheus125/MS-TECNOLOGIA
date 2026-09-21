<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ClientMessage;
use App\Models\SupportTicket;
use App\Models\SupportTicketAttachment;
use App\Models\SupportTicketMessage;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClientPortalSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_cannot_read_or_create_messages_for_another_client(): void
    {
        $tenant = Tenant::create(['name' => 'Portal', 'status' => 'active']);
        $userA = User::factory()->create(['role' => 'cliente', 'tenant_id' => $tenant->id]);
        $userB = User::factory()->create(['role' => 'cliente', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $clientA = Client::create(['tenant_id' => $tenant->id, 'user_id' => $userA->id, 'name' => 'A']);
        $clientB = Client::create(['tenant_id' => $tenant->id, 'user_id' => $userB->id, 'name' => 'B']);
        ClientMessage::create(['client_id' => $clientB->id, 'user_id' => $userB->id, 'subject' => 'Privada', 'message' => 'Não exibir', 'direction' => 'inbound']);

        $this->actingAs($userA)->getJson('/api/client-messages')->assertOk()->assertJsonMissing(['message' => 'Não exibir']);
        $this->actingAs($userA)->postJson('/api/client-messages', [
            'client_id' => $clientB->id,
            'subject' => 'Mensagem do portal',
            'message' => 'Deve pertencer a A',
        ])->assertCreated();
        $this->assertDatabaseHas('client_messages', ['client_id' => $clientA->id, 'message' => 'Deve pertencer a A']);
        $this->assertDatabaseMissing('client_messages', ['client_id' => $clientB->id, 'message' => 'Deve pertencer a A']);
    }

    public function test_client_cannot_download_internal_ticket_attachment(): void
    {
        Storage::fake('local');
        $tenant = Tenant::create(['name' => 'Portal anexos', 'status' => 'active']);
        $user = User::factory()->create(['role' => 'cliente', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $client = Client::create(['tenant_id' => $tenant->id, 'user_id' => $user->id, 'name' => 'Cliente']);
        $ticket = SupportTicket::create(['tenant_id' => $tenant->id, 'client_id' => $client->id, 'user_id' => $user->id, 'title' => 'Chamado', 'description' => 'Teste', 'status' => 'open']);
        $message = SupportTicketMessage::create(['ticket_id' => $ticket->id, 'user_id' => $user->id, 'message' => 'Nota interna', 'is_internal' => true]);
        Storage::disk('local')->put('private/internal.txt', 'segredo');
        $attachment = SupportTicketAttachment::create(['tenant_id' => $tenant->id, 'ticket_id' => $ticket->id, 'message_id' => $message->id, 'uploaded_by' => $user->id, 'file_path' => 'private/internal.txt', 'file_name' => 'internal.txt']);

        $this->actingAs($user)->getJson('/api/support-ticket-attachments/'.$attachment->id.'/download')->assertForbidden();
    }

    public function test_client_cannot_update_another_client_equipment(): void
    {
        $tenant = Tenant::create(['name' => 'Portal equipamentos', 'status' => 'active']);
        $userA = User::factory()->create(['role' => 'cliente', 'tenant_id' => $tenant->id]);
        $userB = User::factory()->create(['role' => 'cliente', 'tenant_id' => $tenant->id]);
        app()->instance('currentTenantId', $tenant->id);
        $clientB = Client::create(['tenant_id' => $tenant->id, 'user_id' => $userB->id, 'name' => 'B']);
        $equipment = \App\Models\ClientEquipment::create(['tenant_id' => $tenant->id, 'client_id' => $clientB->id, 'name' => 'Equipamento', 'status' => 'active']);

        $this->actingAs($userA)->putJson('/api/client-equipments/'.$equipment->id, ['name' => 'Alterado'])->assertForbidden();
    }
}
