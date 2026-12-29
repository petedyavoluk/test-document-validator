<?php

declare(strict_types=1);

namespace Tests\Unit\Rules;

use App\Document;
use App\Rules\ProhibitedWordsRule;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ProhibitedWordsRule::class)]
final class ProhibitedWordsRuleTest extends TestCase
{
    public function testPassesWhenNoProhibitedWordsFound(): void
    {
        $rule = new ProhibitedWordsRule(['secret', 'confidential']);
        $doc = new Document('doc-1', 't1', 'Public quarterly summary.', []);

        self::assertSame([], $rule->validate($doc));
    }

    public function testMatchesCaseInsensitivelyAndHandlesUtf8(): void
    {
        $rule = new ProhibitedWordsRule(['CONFIDENTIAL', 'таємниця', '']);
        $doc = new Document('doc-1', 't1', 'Це Таємниця і confidential draft.', []);

        $errors = $rule->validate($doc);

        self::assertCount(2, $errors);
    }

    public function testPartialWordDoesNotTriggerMatch(): void
    {
        $rule = new ProhibitedWordsRule(['sec']);
        $doc = new Document('doc-1', 't1', 'Public security', []);

        self::assertSame([], $rule->validate($doc));
    }

    public function testMatchesWholeWordWithPunctuation(): void
    {
        $rule = new ProhibitedWordsRule(['secret']);
        $doc = new Document('doc-1', 't1', 'Top (secret), draft.', []);

        $errors = $rule->validate($doc);

        self::assertCount(1, $errors);
    }
}
