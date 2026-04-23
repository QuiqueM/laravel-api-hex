<?php

declare(strict_types=1);

namespace Src\Application\User\RegisterUser;

final readonly class RegisterUserResponse
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public string $createdAt,
    ) {}
}
