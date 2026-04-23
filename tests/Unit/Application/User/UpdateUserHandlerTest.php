<?php

declare(strict_types=1);

namespace Tests\Unit\Application\User;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Src\Application\User\UpdateUser\UpdateUserCommand;
use Src\Application\User\UpdateUser\UpdateUserHandler;
use Src\Application\User\UpdateUser\UpdateUserResponse;
use Src\Domain\User\Entities\User;
use Src\Domain\User\Exceptions\UserAlreadyExistsException;
use Src\Domain\User\Exceptions\UserNotFoundException;
use Src\Domain\User\Repositories\UserRepositoryInterface;
use Src\Domain\User\ValueObjects\Email;
use Src\Domain\User\ValueObjects\Password;
use Src\Domain\User\ValueObjects\UserId;

final class UpdateUserHandlerTest extends TestCase
{
    private UserRepositoryInterface&MockObject $repository;
    private UpdateUserHandler $handler;
    private UserId $userId;
    private User $user;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(UserRepositoryInterface::class);
        $this->handler    = new UpdateUserHandler($this->repository);
        $this->userId     = UserId::generate();
        $this->user       = User::create(
            id: $this->userId,
            name: 'Juan Pérez',
            email: new Email('juan@example.com'),
            password: Password::fromPlainText('secret123'),
        );
    }

    public function test_updates_name_only(): void
    {
        $this->repository->method('findById')->willReturn($this->user);
        $this->repository->expects($this->once())->method('save');

        $response = $this->handler->handle(new UpdateUserCommand(
            id: $this->userId->value(),
            name: 'Nuevo Nombre',
            email: null,
        ));

        $this->assertSame('Nuevo Nombre', $response->name);
        $this->assertSame('juan@example.com', $response->email);
    }

    public function test_updates_email_only(): void
    {
        $this->repository->method('findById')->willReturn($this->user);
        $this->repository->method('existsByEmail')->willReturn(false);
        $this->repository->expects($this->once())->method('save');

        $response = $this->handler->handle(new UpdateUserCommand(
            id: $this->userId->value(),
            name: null,
            email: 'nuevo@example.com',
        ));

        $this->assertSame('Juan Pérez', $response->name);
        $this->assertSame('nuevo@example.com', $response->email);
    }

    public function test_updates_name_and_email(): void
    {
        $this->repository->method('findById')->willReturn($this->user);
        $this->repository->method('existsByEmail')->willReturn(false);
        $this->repository->expects($this->once())->method('save');

        $response = $this->handler->handle(new UpdateUserCommand(
            id: $this->userId->value(),
            name: 'Nuevo Nombre',
            email: 'nuevo@example.com',
        ));

        $this->assertInstanceOf(UpdateUserResponse::class, $response);
        $this->assertSame('Nuevo Nombre', $response->name);
        $this->assertSame('nuevo@example.com', $response->email);
    }

    public function test_throws_when_user_not_found(): void
    {
        $this->repository->method('findById')->willReturn(null);
        $this->repository->expects($this->never())->method('save');

        $this->expectException(UserNotFoundException::class);

        $this->handler->handle(new UpdateUserCommand(
            id: $this->userId->value(),
            name: 'Nuevo Nombre',
            email: null,
        ));
    }

    public function test_throws_when_new_email_belongs_to_another_user(): void
    {
        $this->repository->method('findById')->willReturn($this->user);
        $this->repository->method('existsByEmail')->willReturn(true);
        $this->repository->expects($this->never())->method('save');

        $this->expectException(UserAlreadyExistsException::class);

        $this->handler->handle(new UpdateUserCommand(
            id: $this->userId->value(),
            name: null,
            email: 'otro@example.com',
        ));
    }
}
