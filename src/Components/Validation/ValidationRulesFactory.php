<?php

declare(strict_types=1);

namespace App\Components\Validation;

use App\Components\Validation\Rules\ValidationRuleInterface;
use App\Models\TenantValidationRule;
use RuntimeException;
use InvalidArgumentException;

/**
 * Validation rules factory
 */
class ValidationRulesFactory
{
    /**
     * @var ValidationRulesFactory|null Singleton instance
     */
    private static ?self $instance = null;
    
    /**
     * @var array Validation rules mapping list
     */
    protected array $map = [];

    /**
     * @return self Get singleton instance
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Add or change validation rule by key
     * 
     * @param string $key Validation rule key
     * @param string $className Validation rule class name
     * @return self
     */
    public function set(string $key, string $className): self
    {
        if (!is_subclass_of($className, ValidationRuleInterface::class)) {
            throw new InvalidArgumentException(
                'Class must implement ValidationRuleInterface.'
            );
        }
        $this->map[$key] = $className;
        return $this;
    }

    /**
     * Get validation rule class name by key
     * 
     * @param string $key Validation rule key
     * @return string|null Validation rule class name
     */
    public function get(string $key): ?string
    {
        return $this->map[$key] ?? null;
    }

    /**
     * @param TenantValidationRule $rule Tenant validation rule model
     * @return ValidationRuleInterface Validation rule instance
     * @throws RuntimeException
     */
    public function modelConvert(TenantValidationRule $rule): ValidationRuleInterface
    {
        $className = $this->get($rule->rule);
        if (!$className) {
            throw new RuntimeException('Unsupported rule type.');
        }
        $validatorRule = new $className();
        foreach ($rule->params as $paramName => $paramValue) {
            $validatorRule->{'set'.ucfirst($paramName)}($paramValue);
        }
        return $validatorRule;
    }
}