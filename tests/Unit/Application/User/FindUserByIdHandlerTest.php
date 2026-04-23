<?php

declare(strict_types=1);

namespace Tests\Unit\Application\User;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Src\Application\User\FindUserById\FindUserByIdHandler;
use Src\Application\User\FindUserById\FindUserByIdQuery;
use Src\Application\User\FindUserById\FindUserByIdResponse;
use Src\Domain\User\Entities\User;
use Src\Domain\User\Exceptions\UserNotFoundException;
use Src\Domain\User\Repositories\UserRepositoryInterface;
use Src\Domain\User\ValueObjects\Email;
use Src\Domain\User\ValueObjects\Password;
use Src\Domain\User\ValueObjects\UserId;

final class FindUserByIdHandlerTest extends TestCase
{
    private UserRepositoryInterface&MockObject $repository;
    private FindUserByIdHandler $handler;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(UserRepositoryInterface::class);
        $this->handler    = new FindUserByIdHandler($this->repository);
    }

    public function test_returns_user_when_found(): void
    {
        $id   = UserId::generate();
        $user = User::create(
            id: $id,
            name: 'Juan Pérez',
            email: new Email('juan@example.com'),
            password: Password::fromPlainText('secret123'),
        );

        $this->repository->method('findById')->willReturn($user);

        $response = $this->handler->handle(new FindUserByIdQuery(id: $id->value()));

        $this->assertInstanceOf(FindUserByIdResponse::class, $response);
        $this->assertSame($id->value(), $response->id);
        $this->assertSame('Juan Pérez', $response->name);
        $this->assertSame('juan@example.com', $response->email);
    }

    public function test_throws_when_user_not_found(): void
    {
        $this->repository->method('findById')->willReturn(null);

        $this->expectException(UserNotFoundException::class);

        $this->handler->handle(new FindUserByIdQuery(id: UserId::generate()->value()));
    }
}
