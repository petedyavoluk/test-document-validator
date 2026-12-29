<?php

declare(strict_types=1);

namespace Tests;

use App\Document;
use App\DocumentValidator;
use App\Rules\MaxSizeRule;
use App\Rules\ProhibitedWordsRule;
use App\Rules\RequiredMetadataRule;
use App\TenantRuleResolver;
use PHPUnit\Framework\TestCase;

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

        $this->assertTrue($result->isValid);
        $this->assertSame([], $result->errors);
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

        $this->assertFalse($result->isValid);
        $this->assertCount(3, $result->errors);
    }
}
