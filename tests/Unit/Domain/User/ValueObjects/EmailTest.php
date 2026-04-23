<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\User\ValueObjects;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Src\Domain\User\ValueObjects\Email;

final class EmailTest extends TestCase
{
    public function test_creates_valid_email(): void
    {
        $email = new Email('user@example.com');

        $this->assertSame('user@example.com', $email->value());
    }

    public function test_normalizes_to_lowercase(): void
    {
        $email = new Email('User@Example.COM');

        $this->assertSame('user@example.com', $email->value());
    }

    public function test_trims_whitespace(): void
    {
        $email = new Email('  user@example.com  ');

        $this->assertSame('user@example.com', $email->value());
    }

    public function test_throws_on_invalid_email(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Email('not-an-email');
    }

    public function test_throws_on_empty_string(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Email('');
    }

    public function test_equals_same_email(): void
    {
        $a = new Email('user@example.com');
        $b = new Email('USER@EXAMPLE.COM');

        $this->assertTrue($a->equals($b));
    }

    public function test_not_equals_different_email(): void
    {
        $a = new Email('user@example.com');
        $b = new Email('other@example.com');

        $this->assertFalse($a->equals($b));
    }
}
