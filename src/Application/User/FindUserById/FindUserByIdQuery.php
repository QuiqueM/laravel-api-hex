<?php

declare(strict_types=1);

namespace Src\Application\User\FindUserById;

final readonly class FindUserByIdQuery
{
    public function __construct(
        public string $id,
    ) {}
}
