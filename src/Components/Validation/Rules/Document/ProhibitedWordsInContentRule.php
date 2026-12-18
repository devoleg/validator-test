<?php

declare(strict_types=1);

namespace App\Components\Validation\Rules\Document;

use App\Components\Validation\Rules\ValidationRuleInterface;
use App\Models\Document;
use App\Support\ArrayHelper;

/**
 * Validates document content against a list of prohibited words
 */
class ProhibitedWordsInContentRule extends DocumentValidationRule implements ValidationRuleInterface
{
    /**
     * @var string Default error message
     */
    protected string $message = 'Document content contains the prohibited word{plural} {list}.';

    /**
     * @var list<string> Prohibited words list
     */
    protected array $foundProhibitedWords = [];

    /**
     * @var list<string> Prohibited words list
     */
    protected array $words;

    /**
     * Set prohibited words parameter
     * 
     * @param list<string> $words Prohibited words list
     * @return $this
     */
    public function setWords(array $words): self
    {
        $this->words = $words;
        return $this;
    }
    
    /**
     * Check whether the prohibited words is in content
     *
     * @return bool Is validation passed
     */
    public function validate(): bool
    {
        foreach ($this->words as $word) {
            if (stripos($this->document->content, $word) !== false) {
                $this->foundProhibitedWords[] = $word;
            }
        }
        return empty($this->foundProhibitedWords);
    }

    /**
     * Return validation error message
     *
     * @return string Validation error message
     */
    public function getMessage(): string
    {
        return ArrayHelper::toHumanReadableList($this->foundProhibitedWords, $this->message);
    }
}