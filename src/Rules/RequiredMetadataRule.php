<?php

declare(strict_types=1);

namespace App\Rules;

use App\Document;
use App\ValidationRuleInterface;

final readonly class RequiredMetadataRule implements ValidationRuleInterface
{
    /**
     * @param list<string> $requiredKeys
     */
    public function __construct(
        private array $requiredKeys,
    ) {}

    public function validate(Document $document): array
    {
        $errors = [];

        foreach ($this->requiredKeys as $key) {
            if (!array_key_exists($key, $document->metadata) || $document->metadata[$key] === null || $document->metadata[$key] === '') {
                $errors[] = sprintf('Missing required metadata field: %s.', $key);
            }
        }

        return $errors;
    }
}
