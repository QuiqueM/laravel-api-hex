<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\User\Entities;

use PHPUnit\Framework\TestCase;
use Src\Domain\User\Entities\User;
use Src\Domain\User\ValueObjects\Email;
use Src\Domain\User\ValueObjects\Password;
use Src\Domain\User\ValueObjects\UserId;

final class UserTest extends TestCase
{
    public function test_creates_user_with_generated_id(): void
    {
        $user = User::create(
            id: UserId::generate(),
            name: 'Juan Pérez',
            email: new Email('juan@example.com'),
            password: Password::fromPlainText('secret123'),
        );

        $this->assertSame('Juan Pérez', $user->name());
        $this->assertSame('juan@example.com', $user->email()->value());
        $this->assertInstanceOf(\DateTimeImmutable::class, $user->createdAt());
    }

    public function test_update_name(): void
    {
        $user = $this->makeUser();
        $user->updateName('Nuevo Nombre');

        $this->assertSame('Nuevo Nombre', $user->name());
    }

    public function test_update_email(): void
    {
        $user = $this->makeUser();
        $user->updateEmail(new Email('nuevo@example.com'));

        $this->assertSame('nuevo@example.com', $user->email()->value());
    }

    public function test_id_is_immutable_after_creation(): void
    {
        $id = UserId::generate();
        $user = $this->makeUser(id: $id);

        $this->assertTrue($id->equals($user->id()));
    }

    private function makeUser(?UserId $id = null): User
    {
        return User::create(
            id: $id ?? UserId::generate(),
            name: 'Test User',
            email: new Email('test@example.com'),
            password: Password::fromPlainText('secret123'),
        );
    }
}
