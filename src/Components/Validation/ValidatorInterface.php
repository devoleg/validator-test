<?php

declare(strict_types=1);

namespace App\Components\Validation;

use App\Components\Validation\Rules\ValidationRuleInterface;

/**
 * The contract for validators
 */
interface ValidatorInterface
{
    /**
     * Validate by provided rules
     * 
     * @param list<ValidationRuleInterface> $rules Array of validation rules
     * @return ValidationResult Result of validation
     */
    public function validate(array $rules): ValidationResult;
}