<?php

declare(strict_types=1);

namespace Src\Application\User\FindUserById;

final readonly class FindUserByIdResponse
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public string $createdAt,
    ) {}
}
