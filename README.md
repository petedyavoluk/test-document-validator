# Document Validator (Multi-Tenant)

A document validation component for a multi-tenant platform built with plain PHP 8.1+ (run via Docker in WSL).

## Design Reasoning

The validator follows the Open/Closed Principle: core orchestration (`DocumentValidator`) depends on `ValidationRuleInterface` rather than concrete checks. Each rule encapsulates a single concern (`MaxSizeRule`, `RequiredMetadataRule`, `ProhibitedWordsRule`) and returns validation errors, making it possible to add new rules without modifying existing code.

Tenant-specific rule configuration is resolved by `TenantRuleResolver`, which maps a `tenantId` to its configured rule set and returns an empty list for unknown tenants. Validation outcomes are represented as an immutable `ValidationResult` containing `isValid` and the collected error messages.

## Running

### Demo / Integration Script

```bash
docker compose run --rm php php bin/demo.php
```

### Unit Tests

```bash
docker compose run --rm php ./vendor/bin/phpunit
```
