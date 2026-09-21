<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\WhatsappClick;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsappRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_wpp_redirects_to_configured_whatsapp_url(): void
    {
        config([
            'whatsapp.phone' => '5592981678846',
            'whatsapp.message' => 'Olá, vim pelo site e quero mais informações.',
        ]);

        $response = $this
            ->withHeader('referer', 'https://example.com/')
            ->withHeader('user-agent', 'Feature Test Browser')
            ->get('/wpp');

        $response->assertRedirect('https://wa.me/5592981678846?text=Ol%C3%A1%2C%20vim%20pelo%20site%20e%20quero%20mais%20informa%C3%A7%C3%B5es.');
    }

    public function test_wpp_logs_click_before_redirecting(): void
    {
        config([
            'whatsapp.phone' => '5592981678846',
            'whatsapp.message' => 'Olá, vim pelo site e quero mais informações.',
        ]);

        $this
            ->withHeader('referer', 'https://mstecnologia.dev.br/')
            ->withHeader('user-agent', 'Feature Test Browser')
            ->get('/wpp');

        $this->assertDatabaseHas('whatsapp_clicks', [
            'referer' => 'https://mstecnologia.dev.br/',
            'user_agent' => 'Feature Test Browser',
            'accessed_url' => 'http://localhost/wpp',
        ]);

        $this->assertSame(1, WhatsappClick::count());
    }

    public function test_wpp_fails_safely_when_phone_is_invalid(): void
    {
        config([
            'whatsapp.phone' => '',
            'whatsapp.message' => 'Olá, vim pelo site e quero mais informações.',
        ]);

        $response = $this->get('/wpp');

        $response->assertStatus(503);
        $this->assertDatabaseCount('whatsapp_clicks', 0);
    }

    public function test_wpp_fails_safely_when_message_is_invalid(): void
    {
        config([
            'whatsapp.phone' => '5592981678846',
            'whatsapp.message' => '',
        ]);

        $response = $this->get('/wpp');

        $response->assertStatus(503);
        $this->assertDatabaseCount('whatsapp_clicks', 0);
    }
}
