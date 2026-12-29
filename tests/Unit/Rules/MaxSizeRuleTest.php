<?php

declare(strict_types=1);

namespace Tests\Unit\Rules;

use App\Document;
use App\Rules\MaxSizeRule;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(MaxSizeRule::class)]
final class MaxSizeRuleTest extends TestCase
{
    public function testPassesWhenWithinLimit(): void
    {
        $rule = new MaxSizeRule(10);
        $doc = new Document('doc-1', 't1', 'Short', []);

        self::assertSame([], $rule->validate($doc));
    }

    public function testPassesAtExactLimit(): void
    {
        $rule = new MaxSizeRule(5);
        $doc = new Document('doc-1', 't1', '12345', []);

        self::assertSame([], $rule->validate($doc));
    }

    public function testPassesForEmptyContent(): void
    {
        $rule = new MaxSizeRule(10);
        $doc = new Document('doc-1', 't1', '', []);

        self::assertSame([], $rule->validate($doc));
    }

    public function testFailsWhenExceedsLimit(): void
    {
        $rule = new MaxSizeRule(5);
        $doc = new Document('doc-1', 't1', '123456', []);

        $errors = $rule->validate($doc);

        self::assertCount(1, $errors);
        self::assertStringContainsString('5', $errors[0]);
    }

    public function testRejectsNegativeLimit(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new MaxSizeRule(-1);
    }
}
