<?php

declare(strict_types=1);

namespace Src\Domain\User\Entities;

use Src\Domain\User\ValueObjects\Email;
use Src\Domain\User\ValueObjects\Password;
use Src\Domain\User\ValueObjects\UserId;

final class User
{
    public function __construct(
        private readonly UserId $id,
        private string $name,
        private Email $email,
        private readonly Password $password,
        private readonly \DateTimeImmutable $createdAt,
    ) {}

    public static function create(
        UserId $id,
        string $name,
        Email $email,
        Password $password,
    ): self {
        return new self(
            id: $id,
            name: $name,
            email: $email,
            password: $password,
            createdAt: new \DateTimeImmutable(),
        );
    }

    public function id(): UserId
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function email(): Email
    {
        return $this->email;
    }

    public function password(): Password
    {
        return $this->password;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updateName(string $name): void
    {
        $this->name = $name;
    }

    public function updateEmail(Email $email): void
    {
        $this->email = $email;
    }
}
