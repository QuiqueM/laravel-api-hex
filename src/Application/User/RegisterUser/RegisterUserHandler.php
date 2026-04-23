<?php

declare(strict_types=1);

namespace Src\Application\User\RegisterUser;

use Src\Domain\User\Entities\User;
use Src\Domain\User\Exceptions\UserAlreadyExistsException;
use Src\Domain\User\Repositories\UserRepositoryInterface;
use Src\Domain\User\ValueObjects\Email;
use Src\Domain\User\ValueObjects\Password;
use Src\Domain\User\ValueObjects\UserId;

final class RegisterUserHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function handle(RegisterUserCommand $command): RegisterUserResponse
    {
        $email = new Email($command->email);

        if ($this->userRepository->existsByEmail($email)) {
            throw UserAlreadyExistsException::withEmail($command->email);
        }

        $user = User::create(
            id: UserId::generate(),
            name: $command->name,
            email: $email,
            password: Password::fromPlainText($command->password),
        );

        $this->userRepository->save($user);

        return new RegisterUserResponse(
            id: $user->id()->value(),
            name: $user->name(),
            email: $user->email()->value(),
            createdAt: $user->createdAt()->format(\DateTimeInterface::ATOM),
        );
    }
}
