<?php

declare(strict_types=1);

namespace App\Rules;

use App\Document;
use App\ValidationRuleInterface;

final readonly class ProhibitedWordsRule implements ValidationRuleInterface
{
    /**
     * @param list<string> $words
     */
    public function __construct(
        private array $words,
    ) {}

    public function validate(Document $document): array
    {
        $errors = [];

        foreach ($this->words as $word) {
            if ($word !== '' && mb_stripos($document->content, $word) !== false) {
                $errors[] = sprintf('Document content contains prohibited word: "%s".', $word);
            }
        }

        return $errors;
    }
}
