<?php

declare(strict_types=1);

namespace Src\Domain\User\Repositories;

use Src\Domain\User\Entities\User;
use Src\Domain\User\ValueObjects\Email;
use Src\Domain\User\ValueObjects\UserId;

interface UserRepositoryInterface
{
    public function save(User $user): void;

    public function findById(UserId $id): ?User;

    public function existsByEmail(Email $email, ?UserId $excludeId = null): bool;

    public function existsById(UserId $id): bool;

    public function delete(UserId $id): void;
}
