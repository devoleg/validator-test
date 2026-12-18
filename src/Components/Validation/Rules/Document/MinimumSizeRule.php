<?php

declare(strict_types=1);

namespace App\Components\Validation\Rules\Document;

use App\Components\Validation\Rules\ValidationRuleInterface;
use App\Models\Document;

/**
 * Validates the minimum document size
 */
class MinimumSizeRule extends DocumentValidationRule implements ValidationRuleInterface
{
    /**
     * @var string Default error message
     */
    protected string $message = 'Document is too small. Minimum size is {min_size}B.';

    /**
     * @var int Minimum content size
     */
    protected int $minimumSize;

    /**
     * Set minimum document size parameter
     * 
     * @param int $minimumSize Minimum allowed for document size
     * @return $this
     */
    public function setMinimumSize(int $minimumSize): self
    {
        $this->minimumSize = $minimumSize;
        return $this;
    }
    
    /**
     * Check if document size is valid
     *
     * @return bool Is validation passed
     */
    public function validate(): bool
    {
        return strlen($this->document->content) >= $this->minimumSize;
    }

    /**
     * Return validation error message
     *
     * @return string Return validation error message
     */
    public function getMessage(): string
    {
        return str_replace('{min_size}', (string) $this->minimumSize, $this->message);
    }
}