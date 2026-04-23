<?php

declare(strict_types=1);

namespace Src\Application\User\UpdateUser;

final readonly class UpdateUserCommand
{
    public function __construct(
        public string $id,
        public ?string $name,
        public ?string $email,
    ) {}
}
