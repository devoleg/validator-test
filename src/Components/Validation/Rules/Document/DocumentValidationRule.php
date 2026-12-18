<?php

declare(strict_types=1);

namespace App\Components\Validation\Rules\Document;

use App\Models\Document;

/**
 * Document validation rule abstraction
 */
abstract class DocumentValidationRule
{
    /**
     * @var Document Document to validate
     */
    protected Document $document;

    /**
     * Set document to validate
     * 
     * @param Document $document Document to validate
     * @return self
     */
    public function setDocument(Document $document): self
    {
        $this->document = $document;
        return $this;
    }
}