<?php

declare(strict_types=1);

namespace App;

final class TenantRuleResolver
{
    /**
     * @var array<string, list<ValidationRuleInterface>>
     */
    private array $rulesByTenant = [];

    /**
     * @param list<ValidationRuleInterface> $rules
     */
    public function register(string $tenantId, array $rules): void
    {
        $this->rulesByTenant[$tenantId] = $rules;
    }

    /**
     * @return list<ValidationRuleInterface>
     */
    public function resolveForTenant(string $tenantId): array
    {
        return $this->rulesByTenant[$tenantId] ?? [];
    }
}
