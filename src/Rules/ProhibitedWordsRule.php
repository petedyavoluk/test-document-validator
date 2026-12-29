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
            $normalized = trim($word);
            if ($normalized === '') {
                continue;
            }

            $pattern = sprintf('/(?<!\p{L})%s(?!\p{L})/ui', preg_quote($normalized, '/'));

            if (preg_match($pattern, $document->content) === 1) {
                $errors[] = sprintf('Document content contains prohibited word: "%s".', $word);
            }
        }

        return $errors;
    }
}
