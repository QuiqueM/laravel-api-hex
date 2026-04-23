<?php

declare(strict_types=1);

namespace Tests\Feature\User;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class UpdateUserFeatureTest extends TestCase
{
    use RefreshDatabase;

    private string $userId;

    protected function setUp(): void
    {
        parent::setUp();

        $response = $this->postJson('/api/auth/register', [
            'name'                  => 'Juan Pérez',
            'email'                 => 'juan@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $this->userId = $response->json('data.id');
    }

    public function test_updates_name_only(): void
    {
        $response = $this->patchJson("/api/users/{$this->userId}", [
            'name' => 'Nuevo Nombre',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Nuevo Nombre')
            ->assertJsonPath('data.email', 'juan@example.com');
    }

    public function test_updates_email_only(): void
    {
        $response = $this->patchJson("/api/users/{$this->userId}", [
            'email' => 'nuevo@example.com',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Juan Pérez')
            ->assertJsonPath('data.email', 'nuevo@example.com');
    }

    public function test_updates_name_and_email(): void
    {
        $response = $this->patchJson("/api/users/{$this->userId}", [
            'name'  => 'Nuevo Nombre',
            'email' => 'nuevo@example.com',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Nuevo Nombre')
            ->assertJsonPath('data.email', 'nuevo@example.com');
    }

    public function test_returns_404_when_user_not_found(): void
    {
        $response = $this->patchJson('/api/users/550e8400-e29b-41d4-a716-446655440000', [
            'name' => 'Nuevo Nombre',
        ]);

        $response->assertStatus(404);
    }

    public function test_returns_409_when_email_belongs_to_another_user(): void
    {
        $this->postJson('/api/auth/register', [
            'name'                  => 'Otro Usuario',
            'email'                 => 'otro@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response = $this->patchJson("/api/users/{$this->userId}", [
            'email' => 'otro@example.com',
        ]);

        $response->assertStatus(409);
    }

    public function test_allows_updating_with_own_email(): void
    {
        $response = $this->patchJson("/api/users/{$this->userId}", [
            'email' => 'juan@example.com',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.email', 'juan@example.com');
    }

    public function test_returns_422_when_email_format_is_invalid(): void
    {
        $response = $this->patchJson("/api/users/{$this->userId}", [
            'email' => 'not-an-email',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }
}
