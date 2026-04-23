<?php

declare(strict_types=1);

namespace Src\Application\User\DeleteUser;

final readonly class DeleteUserCommand
{
    public function __construct(
        public string $id,
    ) {}
}
