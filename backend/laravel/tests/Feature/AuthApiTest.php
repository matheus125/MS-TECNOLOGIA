<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_and_access_dashboard(): void
    {
        User::factory()->create([
            'email' => 'admin@email.com',
            'password' => Hash::make('secret123'),
        ]);

        $login = $this->postJson('/api/auth/login', [
            'email' => 'admin@email.com',
            'password' => 'secret123',
        ]);

        $login
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']]);

        $token = $login->json('token');

        $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->getJson('/api/dashboard')->assertUnauthorized();
    }

    public function test_login_blocks_after_five_invalid_attempts(): void
    {
        User::factory()->create([
            'email' => 'admin@email.com',
            'password' => Hash::make('secret123'),
        ]);

        for ($attempt = 1; $attempt <= 4; $attempt++) {
            $this
                ->postJson('/api/auth/login', [
                    'email' => 'admin@email.com',
                    'password' => 'wrong-password',
                ])
                ->assertUnauthorized()
                ->assertJsonPath('message', 'Credenciais inválidas.');
        }

        $this
            ->postJson('/api/auth/login', [
                'email' => 'admin@email.com',
                'password' => 'wrong-password',
            ])
            ->assertStatus(423)
            ->assertJsonPath('message', 'Usuário bloqueado temporariamente por excesso de tentativas.');
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-client')->plainTextToken;

        $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/auth/logout')
            ->assertOk()
            ->assertJsonPath('success', true);
    }
}
