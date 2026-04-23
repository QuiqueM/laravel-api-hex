<?php

declare(strict_types=1);

namespace Src\Application\User\FindUserById;

use Src\Domain\User\Exceptions\UserNotFoundException;
use Src\Domain\User\Repositories\UserRepositoryInterface;
use Src\Domain\User\ValueObjects\UserId;

final class FindUserByIdHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function handle(FindUserByIdQuery $query): FindUserByIdResponse
    {
        $userId = new UserId($query->id);
        $user = $this->userRepository->findById($userId);

        if ($user === null) {
            throw UserNotFoundException::withId($query->id);
        }

        return new FindUserByIdResponse(
            id: $user->id()->value(),
            name: $user->name(),
            email: $user->email()->value(),
            createdAt: $user->createdAt()->format(\DateTimeInterface::ATOM),
        );
    }
}
