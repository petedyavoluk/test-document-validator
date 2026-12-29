<?php

declare(strict_types=1);

namespace Tests\Unit\Rules;

use App\Document;
use App\Rules\RequiredMetadataRule;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(RequiredMetadataRule::class)]
final class RequiredMetadataRuleTest extends TestCase
{
    public function testPassesWhenAllRequiredKeysPresent(): void
    {
        $rule = new RequiredMetadataRule(['author', 'doc_type']);
        $doc = new Document('doc-1', 't1', 'text', [
            'author' => 'Jane',
            'doc_type' => 'report',
        ]);

        self::assertSame([], $rule->validate($doc));
    }

    public function testFailsForMissingNullAndEmptyStringValues(): void
    {
        $rule = new RequiredMetadataRule(['author', 'title', 'version', 'status']);
        $doc = new Document('doc-1', 't1', 'text', [
            'title' => null,
            'version' => '',
            'status' => 'draft',
        ]);

        $errors = $rule->validate($doc);

        self::assertCount(3, $errors);
    }
}
