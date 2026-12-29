<?php

declare(strict_types=1);

use App\Document;
use App\DocumentValidator;
use App\Rules\MaxSizeRule;
use App\Rules\ProhibitedWordsRule;
use App\Rules\RequiredMetadataRule;
use App\TenantRuleResolver;

require __DIR__ . '/../vendor/autoload.php';

$resolver = new TenantRuleResolver();

$resolver->register('tenant-alpha', [
    new MaxSizeRule(1024),
    new RequiredMetadataRule(['author', 'doc_type']),
    new ProhibitedWordsRule(['confidential', 'secret']),
]);

$resolver->register('tenant-beta', [
    new MaxSizeRule(128),
]);

$validator = new DocumentValidator($resolver);

$validDoc = new Document(
    id: 'doc-1',
    tenantId: 'tenant-alpha',
    content: 'Quarterly logistics summary.',
    metadata: ['author' => 'Jane', 'doc_type' => 'report'],
);

$invalidDoc = new Document(
    id: 'doc-2',
    tenantId: 'tenant-alpha',
    content: 'This draft contains SECRET info.',
    metadata: ['author' => 'Jane'],
);

foreach ([$validDoc, $invalidDoc] as $doc) {
    $rules = $resolver->resolveForTenant($doc->tenantId);
    $result = $validator->validate($doc);

    echo sprintf(
        "[%s] rules=%d valid=%s errors=%s\n",
        $doc->id,
        count($rules),
        $result->isValid ? 'true' : 'false',
        json_encode($result->errors, JSON_UNESCAPED_SLASHES),
    );
}
