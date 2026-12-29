<?php

declare(strict_types=1);

namespace App\Rules;

use App\Document;
use App\ValidationRuleInterface;
use InvalidArgumentException;

final readonly class MaxSizeRule implements ValidationRuleInterface
{
    public function __construct(
        private int $maxBytes,
    ) {
        if ($this->maxBytes < 0) {
            throw new InvalidArgumentException('Maximum document size cannot be negative.');
        }
    }

    public function validate(Document $document): array
    {
        $size = strlen($document->content);

        if ($size > $this->maxBytes) {
            return [sprintf('Document size (%d bytes) exceeds maximum (%d bytes).', $size, $this->maxBytes)];
        }

        return [];
    }
}
