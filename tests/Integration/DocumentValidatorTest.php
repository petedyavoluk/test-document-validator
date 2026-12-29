<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Document;
use App\DocumentValidator;
use App\Rules\MaxSizeRule;
use App\Rules\ProhibitedWordsRule;
use App\Rules\RequiredMetadataRule;
use App\TenantRuleResolver;
use App\ValidationResult;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DocumentValidator::class)]
final class DocumentValidatorTest extends TestCase
{
    public function testValidDocumentPasses(): void
    {
        $resolver = new TenantRuleResolver();
        $resolver->register('t1', [
            new MaxSizeRule(100),
            new RequiredMetadataRule(['title']),
            new ProhibitedWordsRule(['banned']),
        ]);

        $validator = new DocumentValidator($resolver);
        $doc = new Document('1', 't1', 'Clean text', ['title' => 'Spec']);

        $result = $validator->validate($doc);

        self::assertTrue($result->isValid);
        self::assertSame([], $result->errors);
    }

    public function testInvalidDocumentCollectsAllErrors(): void
    {
        $resolver = new TenantRuleResolver();
        $resolver->register('t1', [
            new MaxSizeRule(5),
            new RequiredMetadataRule(['title']),
            new ProhibitedWordsRule(['banned']),
        ]);

        $validator = new DocumentValidator($resolver);
        $doc = new Document('2', 't1', 'This is banned text', []);

        $result = $validator->validate($doc);

        self::assertFalse($result->isValid);
        self::assertCount(3, $result->errors);
    }

    public function testUnknownTenantReturnsValidResultWithNoRules(): void
    {
        $resolver = new TenantRuleResolver();
        $validator = new DocumentValidator($resolver);

        $doc = new Document('3', 'unknown-tenant', 'Anything goes', []);
        $result = $validator->validate($doc);

        self::assertSame([], $resolver->resolveForTenant('unknown-tenant'));
        self::assertTrue($result->isValid);
        self::assertSame([], $result->errors);
    }

    public function testTenantRulesAreIsolatedAndCanBeOverwritten(): void
    {
        $resolver = new TenantRuleResolver();
        $resolver->register('t1', [new RequiredMetadataRule(['author'])]);
        $resolver->register('t2', [new MaxSizeRule(10)]);

        $validator = new DocumentValidator($resolver);

        $docT2 = new Document('4', 't2', 'short', []);
        self::assertTrue($validator->validate($docT2)->isValid);

        $resolver->register('t2', [new RequiredMetadataRule(['doc_type'])]);
        $result = $validator->validate($docT2);

        self::assertFalse($result->isValid);
        self::assertCount(1, $result->errors);
    }

    public function testValidationResultNamedConstructorsNormalizeErrors(): void
    {
        $valid = ValidationResult::valid();
        self::assertTrue($valid->isValid);
        self::assertSame([], $valid->errors);

        $invalid = ValidationResult::invalid([10 => 'First', 25 => 'Second']);
        self::assertFalse($invalid->isValid);
        self::assertSame(['First', 'Second'], $invalid->errors);
    }
}
