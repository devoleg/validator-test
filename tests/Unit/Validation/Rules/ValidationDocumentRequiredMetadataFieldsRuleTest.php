<?php

declare(strict_types=1);

namespace Test\Unit\Validation\Rules;

use App\Components\Validation\Rules\Document\RequiredMetadataFieldsRule;
use App\Models\Document;
use Error;
use Test\TestCase;

class ValidationDocumentRequiredMetadataFieldsRuleTest extends TestCase
{
    /**
     * Tests whether validation throws an error if document is not set
     *
     * @return void
     */
    public function testValidationThrowsErrorIfDocumentIsNotSet(): void
    {
        $this->expectException(Error::class);

        $rule = new RequiredMetadataFieldsRule();
        $valid = $rule->validate();
    }

    /**
     * Tests whether validation throws an error if fields parameter is not set
     *
     * @return void
     */
    public function testValidationThrowsErrorIfFieldsParameterIsNotSet(): void
    {
        $this->expectException(Error::class);

        $rule = new RequiredMetadataFieldsRule();
        $valid = $rule->validate();
    }

    /**
     * Test whether validation fails if metadata has no required fields
     *
     * @return void
     */
    public function testValidationFailsIfMetadataHasNoRequiredField(): void
    {
        $document = new Document([
            'id'       => 1,
            'tenantId' => 1,
            'content'  => 'Content.',
            'metadata' => [
                'mimeType' => 'application/pdf'
            ],
        ]);

        $rule = new RequiredMetadataFieldsRule()
            ->setDocument($document)
            ->setFields(['author']);

        $valid = $rule->validate();
        $this->assertFalse($valid);
        $this->assertNotEmpty($rule->getMessage());
        $this->assertStringContainsString('author', $rule->getMessage());

        $rule = new RequiredMetadataFieldsRule()
            ->setDocument($document)
            ->setFields(['author', 'date']);

        $valid = $rule->validate();
        $this->assertFalse($valid);
        $this->assertNotEmpty($rule->getMessage());
        $this->assertStringContainsString('author and date', $rule->getMessage());

        $rule = new RequiredMetadataFieldsRule()
            ->setDocument($document)
            ->setFields(['author', 'date', 'location']);

        $valid = $rule->validate();
        $this->assertFalse($valid);
        $this->assertNotEmpty($rule->getMessage());
        $this->assertStringContainsString('author, date and location', $rule->getMessage());

        $rule = new RequiredMetadataFieldsRule()
            ->setDocument($document)
            ->setFields(['author', 'mimeType']);

        $valid = $rule->validate();
        $this->assertFalse($valid);
        $this->assertNotEmpty($rule->getMessage());
        $this->assertStringContainsString('author', $rule->getMessage());
    }

    /**
     * Test whether validation fails if metadata has all required fields
     *
     * @return void
     */
    public function testValidationPassesIfAllRequiredMetadataFieldsExist(): void
    {
        $document = new Document([
            'id'       => 1,
            'tenantId' => 1,
            'content'  => 'Content.',
            'metadata' => [
                'mimeType' => 'application/pdf',
                'author' => 'Creator',
                'date' => '01/01/2026',
                'location' => 'London, UK',
            ],
        ]);

        $rule = new RequiredMetadataFieldsRule()
            ->setDocument($document)
            ->setFields(['mimeType']);

        $valid = $rule->validate();
        $this->assertTrue($valid);
        $this->assertNotEmpty($rule->getMessage());

        $rule = new RequiredMetadataFieldsRule()
            ->setDocument($document)
            ->setFields(['mimeType', 'author', 'location']);

        $valid = $rule->validate();
        $this->assertTrue($valid);
        $this->assertNotEmpty($rule->getMessage());
    }
}