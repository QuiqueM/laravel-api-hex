<?php

declare(strict_types=1);

namespace Tests\Feature\User;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class FindUserByIdFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_200_with_user_data(): void
    {
        $created = $this->postJson('/api/auth/register', [
            'name'                  => 'Juan Pérez',
            'email'                 => 'juan@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $id = $created->json('data.id');

        $response = $this->getJson("/api/users/{$id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => ['id', 'name', 'email', 'created_at'],
            ])
            ->assertJsonPath('data.id', $id)
            ->assertJsonPath('data.email', 'juan@example.com');
    }

    public function test_returns_404_when_user_not_found(): void
    {
        $response = $this->getJson('/api/users/550e8400-e29b-41d4-a716-446655440000');

        $response->assertStatus(404)
            ->assertJsonStructure(['message']);
    }

    public function test_response_does_not_contain_password(): void
    {
        $created = $this->postJson('/api/auth/register', [
            'name'                  => 'Juan Pérez',
            'email'                 => 'juan@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $id = $created->json('data.id');
        $response = $this->getJson("/api/users/{$id}");

        $response->assertStatus(200);
        $this->assertArrayNotHasKey('password', $response->json('data'));
    }
}
