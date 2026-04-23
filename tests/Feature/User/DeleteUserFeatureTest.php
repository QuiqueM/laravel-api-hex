<?php

declare(strict_types=1);

namespace Tests\Feature\User;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class DeleteUserFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_deletes_user_and_returns_204(): void
    {
        $created = $this->postJson('/api/auth/register', [
            'name'                  => 'Juan Pérez',
            'email'                 => 'juan@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $id = $created->json('data.id');

        $this->deleteJson("/api/users/{$id}")->assertStatus(204);
    }

    public function test_user_no_longer_found_after_deletion(): void
    {
        $created = $this->postJson('/api/auth/register', [
            'name'                  => 'Juan Pérez',
            'email'                 => 'juan@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $id = $created->json('data.id');

        $this->deleteJson("/api/users/{$id}");
        $this->getJson("/api/users/{$id}")->assertStatus(404);
    }

    public function test_returns_404_when_user_not_found(): void
    {
        $response = $this->deleteJson('/api/users/550e8400-e29b-41d4-a716-446655440000');

        $response->assertStatus(404)
            ->assertJsonStructure(['message']);
    }

    public function test_same_email_can_be_registered_after_deletion(): void
    {
        $created = $this->postJson('/api/auth/register', [
            'name'                  => 'Juan Pérez',
            'email'                 => 'juan@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $id = $created->json('data.id');
        $this->deleteJson("/api/users/{$id}");

        $response = $this->postJson('/api/auth/register', [
            'name'                  => 'Otro Juan',
            'email'                 => 'juan@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertStatus(201);
    }
}
