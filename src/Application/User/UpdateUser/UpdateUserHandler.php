<?php

declare(strict_types=1);

namespace Src\Application\User\UpdateUser;

use Src\Domain\User\Exceptions\UserAlreadyExistsException;
use Src\Domain\User\Exceptions\UserNotFoundException;
use Src\Domain\User\Repositories\UserRepositoryInterface;
use Src\Domain\User\ValueObjects\Email;
use Src\Domain\User\ValueObjects\UserId;

final class UpdateUserHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function handle(UpdateUserCommand $command): UpdateUserResponse
    {
        $userId = new UserId($command->id);
        $user = $this->userRepository->findById($userId);

        if ($user === null) {
            throw UserNotFoundException::withId($command->id);
        }

        if ($command->name !== null) {
            $user->updateName($command->name);
        }

        if ($command->email !== null) {
            $newEmail = new Email($command->email);

            if ($this->userRepository->existsByEmail($newEmail, excludeId: $userId)) {
                throw UserAlreadyExistsException::withEmail($command->email);
            }

            $user->updateEmail($newEmail);
        }

        $this->userRepository->save($user);

        return new UpdateUserResponse(
            id: $user->id()->value(),
            name: $user->name(),
            email: $user->email()->value(),
            createdAt: $user->createdAt()->format(\DateTimeInterface::ATOM),
        );
    }
}
