<?php

declare(strict_types=1);

namespace App\Components\Validation\Rules\Document;

use App\Components\Validation\Rules\ValidationRuleInterface;
use App\Models\Document;

/**
 * Validates the maximum document size
 */
class MaximumSizeRule extends DocumentValidationRule implements ValidationRuleInterface
{
    /**
     * @var string Default error message
     */
    protected string $message = 'Document is too large. Maximum size is {max_size}B.';

    /**
     * @var int Maximum content size
     */
    protected int $maximumSize;

    /**
     * Set maximum document size parameter
     * 
     * @param int $maximumSize Maximum allowed for document size
     * @return DocumentValidationRule
     */
    public function setMaximumSize(int $maximumSize): DocumentValidationRule
    {
        $this->maximumSize = $maximumSize;
        return $this;
    }
    
    /**
     * Check if document size is valid
     *
     * @return bool Is validation passed
     */
    public function validate(): bool
    {
        return strlen($this->document->content) <= $this->maximumSize;
        
    }

    /**
     * Return validation error message
     *
     * @return string Return validation error message
     */
    public function getMessage(): string
    {
        return str_replace('{max_size}', (string) $this->maximumSize, $this->message);
    }
}