<?php

declare(strict_types=1);

namespace Src\Domain\User\Exceptions;

use DomainException;

final class UserAlreadyExistsException extends DomainException
{
    public static function withEmail(string $email): self
    {
        return new self("A user with email '{$email}' already exists.");
    }
}
