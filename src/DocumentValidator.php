<?php

declare(strict_types=1);

namespace App;

final readonly class DocumentValidator
{
    public function __construct(
        private TenantRuleResolver $ruleResolver,
    ) {}

    public function validate(Document $document): ValidationResult
    {
        $rules = $this->ruleResolver->resolveForTenant($document->tenantId);
        $errors = [];

        foreach ($rules as $rule) {
            foreach ($rule->validate($document) as $error) {
                $errors[] = $error;
            }
        }

        return $errors === []
            ? ValidationResult::valid()
            : ValidationResult::invalid($errors);
    }
}
