<?php

declare(strict_types=1);

namespace Tests\Unit\Application\User;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Src\Application\User\DeleteUser\DeleteUserCommand;
use Src\Application\User\DeleteUser\DeleteUserHandler;
use Src\Domain\User\Exceptions\UserNotFoundException;
use Src\Domain\User\Repositories\UserRepositoryInterface;
use Src\Domain\User\ValueObjects\UserId;

final class DeleteUserHandlerTest extends TestCase
{
    private UserRepositoryInterface&MockObject $repository;
    private DeleteUserHandler $handler;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(UserRepositoryInterface::class);
        $this->handler    = new DeleteUserHandler($this->repository);
    }

    public function test_deletes_user_successfully(): void
    {
        $this->repository->method('existsById')->willReturn(true);
        $this->repository->expects($this->once())->method('delete');

        $this->handler->handle(new DeleteUserCommand(id: UserId::generate()->value()));
    }

    public function test_throws_when_user_not_found(): void
    {
        $this->repository->method('existsById')->willReturn(false);
        $this->repository->expects($this->never())->method('delete');

        $this->expectException(UserNotFoundException::class);

        $this->handler->handle(new DeleteUserCommand(id: UserId::generate()->value()));
    }
}
