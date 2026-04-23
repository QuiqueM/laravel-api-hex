<?php

declare(strict_types=1);

namespace Src\Domain\User\Exceptions;

use DomainException;

final class UserNotFoundException extends DomainException
{
    public static function withId(string $id): self
    {
        return new self("User with id '{$id}' not found.");
    }
}
