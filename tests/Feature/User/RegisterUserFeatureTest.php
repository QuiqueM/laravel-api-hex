<?php

declare(strict_types=1);

namespace Tests\Feature\User;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class RegisterUserFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_registers_user_and_returns_201(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name'                  => 'Juan Pérez',
            'email'                 => 'juan@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => ['id', 'name', 'email', 'created_at'],
            ])
            ->assertJsonPath('data.name', 'Juan Pérez')
            ->assertJsonPath('data.email', 'juan@example.com');
    }

    public function test_returns_409_when_email_already_registered(): void
    {
        $payload = [
            'name'                  => 'Juan Pérez',
            'email'                 => 'juan@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ];

        $this->postJson('/api/auth/register', $payload);
        $response = $this->postJson('/api/auth/register', $payload);

        $response->assertStatus(409)
            ->assertJsonStructure(['message']);
    }

    public function test_returns_422_when_name_is_missing(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'email'                 => 'juan@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }

    public function test_returns_422_when_email_is_invalid(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name'                  => 'Juan Pérez',
            'email'                 => 'not-an-email',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_returns_422_when_password_not_confirmed(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name'                  => 'Juan Pérez',
            'email'                 => 'juan@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'different',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    public function test_response_does_not_contain_password(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name'                  => 'Juan Pérez',
            'email'                 => 'juan@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertStatus(201);
        $this->assertArrayNotHasKey('password', $response->json('data'));
    }
}
