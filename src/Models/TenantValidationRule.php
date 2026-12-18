<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Tenant validation rule model
 */
class TenantValidationRule
{
    /**
     * @var int Owner tenant ID
     */
    public int $tenantId;

    /**
     * @var string Context for this rule
     */
    public string $context;

    /**
     * @var string Rule key
     */
    public string $rule;

    /**
     * @var array Rule parameters for validation
     */
    public array $params;

    /**
     * Constructor
     *
     * @param array{
     *      tenantId?: int|null,
     *      context?: string,
     *      rule?: string,
     *      params?: array<string, mixed>
     * } $properties
     */
    public function __construct(array $properties = [])
    {
        foreach (['tenantId', 'context', 'rule', 'params'] as $property) {
            if (isset($properties[$property])) {
                $this->$property = $properties[$property];
            }
        }
    }
}