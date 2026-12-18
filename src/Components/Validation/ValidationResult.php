<?php

declare(strict_types=1);

namespace App\Components\Validation;

/**
 * Validation result object
 */
readonly class ValidationResult
{
    /**
     * Constructor
     * 
     * @param bool $isValid Whether the validation result is valid
     * @param list<string> $errors Errors list
     */
    public function __construct(
        public bool $isValid,
        public array $errors = []
    )
    {}
}