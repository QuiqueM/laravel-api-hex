<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\User\ValueObjects;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Src\Domain\User\ValueObjects\UserId;

final class UserIdTest extends TestCase
{
    public function test_creates_from_valid_uuid(): void
    {
        $id = new UserId('550e8400-e29b-41d4-a716-446655440000');

        $this->assertSame('550e8400-e29b-41d4-a716-446655440000', $id->value());
    }

    public function test_generates_valid_uuid(): void
    {
        $id = UserId::generate();

        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/',
            $id->value()
        );
    }

    public function test_throws_on_invalid_uuid(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new UserId('not-a-uuid');
    }

    public function test_equals_same_id(): void
    {
        $a = new UserId('550e8400-e29b-41d4-a716-446655440000');
        $b = new UserId('550e8400-e29b-41d4-a716-446655440000');

        $this->assertTrue($a->equals($b));
    }

    public function test_not_equals_different_id(): void
    {
        $a = UserId::generate();
        $b = UserId::generate();

        $this->assertFalse($a->equals($b));
    }
}
