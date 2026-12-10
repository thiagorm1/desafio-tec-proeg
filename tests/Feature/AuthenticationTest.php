<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_user_can_login_with_valid_credentials(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'password',
        ])
            ->assertOk()
            ->assertJsonPath('data.email', 'user@example.com')
            ->assertJsonStructure(['token']);
    }

    public function test_login_rejects_invalid_credentials_and_duplicate_registration(): void
    {
        User::factory()->create(['email' => 'user@example.com']);

        $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'senha-incorreta',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Credenciais inválidas.');

        $this->postJson('/api/register', [
            'name' => 'Novo Usuário',
            'email' => 'user@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

    }
}
