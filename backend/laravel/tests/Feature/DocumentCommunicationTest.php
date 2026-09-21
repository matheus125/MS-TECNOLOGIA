<?php

namespace Tests\Feature;

use App\Models\AutomationRule;
use App\Models\Client;
use App\Models\Document;
use App\Models\Quote;
use App\Models\Tenant;
use App\Services\AutomationEngineService;
use App\Services\EmailService;
use App\Services\PdfService;
use App\Services\WhatsappService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentCommunicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_generated_document_is_a_real_private_pdf(): void
    {
        Storage::fake('local');
        $tenant = Tenant::create(['name' => 'Tenant PDF', 'status' => 'active']);
        app()->instance('currentTenantId', $tenant->id);
        $quote = Quote::create(['tenant_id' => $tenant->id, 'quote_number' => 'ORC-1', 'title' => 'Proposta', 'description' => 'Serviço', 'status' => 'draft']);

        $document = app(PdfService::class)->generate($quote, 'quote');
        $contents = Storage::disk('local')->get($document->file_path);
        $this->assertStringStartsWith('%PDF-', $contents);
        $this->assertSame('application/pdf', $document->mime_type);
        $this->assertStringStartsWith('generated-pdfs/', $document->file_path);
    }

    public function test_email_and_whatsapp_remain_prepared_without_external_delivery(): void
    {
        $tenant = Tenant::create(['name' => 'Tenant Comunicação', 'status' => 'active']);
        app()->instance('currentTenantId', $tenant->id);
        $client = Client::create(['tenant_id' => $tenant->id, 'name' => 'Cliente', 'email' => 'cliente@example.test']);
        $email = app(EmailService::class)->sendModel($client, $client->email, 'Assunto', 'Mensagem');
        $this->assertContains($email->status, ['prepared', 'sent']);
        $message = app(WhatsappService::class)->markPrepared(app(WhatsappService::class)->queueMessage([
            'tenant_id' => $tenant->id, 'client_id' => $client->id, 'phone' => '92999999999', 'message' => 'Olá', 'idempotency_key' => 'msg-1',
        ]));
        $this->assertSame('prepared', $message->status);
        $this->assertSame($message->id, app(WhatsappService::class)->queueMessage(['idempotency_key' => 'msg-1', 'phone' => '0', 'message' => 'duplicada'])->id);
    }

    public function test_automation_executes_actions_once_and_logs_result(): void
    {
        $tenant = Tenant::create(['name' => 'Tenant Automação', 'status' => 'active']);
        app()->instance('currentTenantId', $tenant->id);
        $quote = Quote::create(['tenant_id' => $tenant->id, 'quote_number' => 'ORC-2', 'title' => 'Proposta', 'status' => 'draft']);
        $rule = AutomationRule::create(['name' => 'Marcar enviado', 'trigger' => 'quote.created', 'conditions' => ['status' => 'draft'], 'actions' => [['action' => 'set_status', 'status' => 'sent']], 'status' => 'active']);

        $this->assertSame(1, app(AutomationEngineService::class)->run('quote.created', $quote));
        $this->assertSame(0, app(AutomationEngineService::class)->run('quote.created', $quote->fresh()));
        $this->assertSame('sent', $quote->fresh()->status);
        $this->assertDatabaseHas('automation_logs', ['automation_rule_id' => $rule->id, 'status' => 'success']);
    }
}
