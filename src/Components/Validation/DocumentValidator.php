<?php

declare(strict_types=1);

namespace App\Components\Validation;

use App\Components\Validation\Rules\ValidationRuleInterface;
use App\Models\Document;

/**
 * Document validator
 */
class DocumentValidator implements ValidatorInterface
{
    /**
     * @param Document $document Document to validate
     */
    public function __construct(protected Document $document)
    {}
    
    /**
     * Validate the document
     * 
     * @param list<ValidationRuleInterface> $rules Array of validation rules
     * @return ValidationResult Result of validation
     */
    public function validate(array $rules): ValidationResult
    {
        $isValid = true;
        $errors = [];
        
        foreach ($rules as $rule) {
            if (!$rule->validate()) {
                $isValid = false;
                $errors[] = $rule->getMessage();
            }
        }
        
        return new ValidationResult($isValid, $errors);
    }
}