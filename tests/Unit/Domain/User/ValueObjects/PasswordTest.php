<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\User\ValueObjects;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Src\Domain\User\ValueObjects\Password;

final class PasswordTest extends TestCase
{
    public function test_hashes_plain_text_password(): void
    {
        $password = Password::fromPlainText('secret123');

        $this->assertTrue(password_verify('secret123', $password->value()));
    }

    public function test_throws_when_password_too_short(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Password::fromPlainText('short');
    }

    public function test_accepts_exactly_eight_characters(): void
    {
        $password = Password::fromPlainText('12345678');

        $this->assertNotEmpty($password->value());
    }

    public function test_from_hash_stores_value_as_is(): void
    {
        $hash = password_hash('secret123', PASSWORD_BCRYPT);
        $password = Password::fromHash($hash);

        $this->assertSame($hash, $password->value());
    }

    public function test_two_hashes_of_same_plain_are_different(): void
    {
        $a = Password::fromPlainText('secret123');
        $b = Password::fromPlainText('secret123');

        // bcrypt generates a new salt each time
        $this->assertNotSame($a->value(), $b->value());
    }
}
