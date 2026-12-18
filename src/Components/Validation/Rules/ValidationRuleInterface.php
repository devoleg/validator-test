<?php

declare(strict_types=1);

namespace App\Components\Validation\Rules;

/**
 * The contract for document validation rules
 */
interface ValidationRuleInterface
{
    /**
     * Execute validation  rule
     * 
     * @return bool Is validation passed
     */
    public function validate(): bool;

    /**
     * Return validation error message
     * 
     * @return string Return validation error message
     */
    public function getMessage(): string;
}