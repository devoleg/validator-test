<?php

declare(strict_types=1);

namespace App\Components\Validation\Rules\Document;

use App\Components\Validation\Rules\ValidationRuleInterface;
use App\Models\Document;
use App\Support\ArrayHelper;

/**
 * Validates the presence of required metadata fields
 */
class RequiredMetadataFieldsRule extends DocumentValidationRule implements ValidationRuleInterface
{
    /**
     * @var string Default error message
     */
    protected string $message = 'Missing {list} metadata field{plural}.';

    /**
     * @var list<string> Missing fields list
     */
    protected array $missingFields = [];

    /**
     * @var list<string> Required fields
     */
    protected array $fields;

    /**
     * Set required fields parameter
     * 
     * @param list<string> $fields
     * @return $this
     */
    public function setFields(array $fields): self
    {
        $this->fields = $fields;
        return $this;
    }

    /**
     * Check whether the required metadata fields exist
     *
     * @return bool Is validation passed
     */
    public function validate(): bool
    {
        foreach ($this->fields as $field) {
            if (!array_key_exists($field, $this->document->metadata)) {
                $this->missingFields[] = $field;
            }
        }
        return empty($this->missingFields);
    }

    /**
     * Return validation error message
     *
     * @return string Validation error message
     */
    public function getMessage(): string
    {
        return ArrayHelper::toHumanReadableList($this->missingFields, $this->message);
    }
}