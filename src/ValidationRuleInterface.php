<?php

declare(strict_types=1);

namespace App;

interface ValidationRuleInterface
{
    /**
     * @return list<string>
     */
    public function validate(Document $document): array;
}
