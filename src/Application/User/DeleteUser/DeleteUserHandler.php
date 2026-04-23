<?php

declare(strict_types=1);

namespace Src\Application\User\DeleteUser;

use Src\Domain\User\Exceptions\UserNotFoundException;
use Src\Domain\User\Repositories\UserRepositoryInterface;
use Src\Domain\User\ValueObjects\UserId;

final class DeleteUserHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function handle(DeleteUserCommand $command): void
    {
        $userId = new UserId($command->id);

        if (!$this->userRepository->existsById($userId)) {
            throw UserNotFoundException::withId($command->id);
        }

        $this->userRepository->delete($userId);
    }
}
