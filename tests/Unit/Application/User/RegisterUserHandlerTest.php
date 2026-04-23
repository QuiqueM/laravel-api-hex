<?php

declare(strict_types=1);

namespace Tests\Unit\Application\User;

use InvalidArgumentException;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Src\Application\User\RegisterUser\RegisterUserCommand;
use Src\Application\User\RegisterUser\RegisterUserHandler;
use Src\Application\User\RegisterUser\RegisterUserResponse;
use Src\Domain\User\Exceptions\UserAlreadyExistsException;
use Src\Domain\User\Repositories\UserRepositoryInterface;
use Src\Domain\User\ValueObjects\Email;

final class RegisterUserHandlerTest extends TestCase
{
    private UserRepositoryInterface&MockObject $repository;
    private RegisterUserHandler $handler;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(UserRepositoryInterface::class);
        $this->handler    = new RegisterUserHandler($this->repository);
    }

    public function test_registers_user_successfully(): void
    {
        $this->repository->expects($this->once())
            ->method('existsByEmail')
            ->willReturn(false);

        $this->repository->expects($this->once())
            ->method('save');

        $response = $this->handler->handle(new RegisterUserCommand(
            name: 'Juan Pérez',
            email: 'juan@example.com',
            password: 'secret123',
        ));

        $this->assertInstanceOf(RegisterUserResponse::class, $response);
        $this->assertSame('Juan Pérez', $response->name);
        $this->assertSame('juan@example.com', $response->email);
        $this->assertNotEmpty($response->id);
    }

    public function test_throws_when_email_already_exists(): void
    {
        $this->repository->expects($this->once())
            ->method('existsByEmail')
            ->willReturn(true);

        $this->repository->expects($this->never())->method('save');

        $this->expectException(UserAlreadyExistsException::class);

        $this->handler->handle(new RegisterUserCommand(
            name: 'Juan Pérez',
            email: 'juan@example.com',
            password: 'secret123',
        ));
    }

    public function test_throws_on_invalid_email(): void
    {
        $this->repository->expects($this->never())->method('existsByEmail');
        $this->repository->expects($this->never())->method('save');

        $this->expectException(InvalidArgumentException::class);

        $this->handler->handle(new RegisterUserCommand(
            name: 'Juan Pérez',
            email: 'not-an-email',
            password: 'secret123',
        ));
    }

    public function test_throws_on_short_password(): void
    {
        $this->repository->method('existsByEmail')->willReturn(false);
        $this->repository->expects($this->never())->method('save');

        $this->expectException(InvalidArgumentException::class);

        $this->handler->handle(new RegisterUserCommand(
            name: 'Juan Pérez',
            email: 'juan@example.com',
            password: '123',
        ));
    }
}
