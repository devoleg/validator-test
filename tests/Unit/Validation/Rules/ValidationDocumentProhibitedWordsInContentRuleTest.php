<?php

declare(strict_types=1);

namespace Test\Unit\Validation\Rules;

use App\Components\Validation\Rules\Document\ProhibitedWordsInContentRule;
use App\Models\Document;
use Error;
use Test\TestCase;

class ValidationDocumentProhibitedWordsInContentRuleTest extends TestCase
{
    /**
     * Tests whether validation throws an error if document is not set
     *
     * @return void
     */
    public function testValidationThrowsErrorIfDocumentIsNotSet(): void
    {
        $this->expectException(Error::class);

        $rule = new ProhibitedWordsInContentRule();
        $valid = $rule->validate();
    }

    /**
     * Tests whether validation throws an error if words parameter is not set
     *
     * @return void
     */
    public function testValidationThrowsErrorIfWordsParameterIsNotSet(): void
    {
        $this->expectException(Error::class);

        $rule = new ProhibitedWordsInContentRule();
        $valid = $rule->validate();
    }

    /**
     * Test whether validation fails if content has prohibited word
     * 
     * @return void
     */
    public function testValidationFailsIfContentHasProhibitedWord(): void
    {
        $document = new Document([
            'id'       => 1,
            'tenantId' => 1,
            'content'  => 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.',
            'metadata' => [],
        ]);

        $rule = new ProhibitedWordsInContentRule()
            ->setDocument($document)
            ->setWords(['established']);

        $valid = $rule->validate();
        $this->assertFalse($valid);
        $this->assertNotEmpty($rule->getMessage());
        $this->assertStringContainsStringIgnoringCase('established', $rule->getMessage());

        $rule = new ProhibitedWordsInContentRule()
            ->setDocument($document)
            ->setWords(['established', 'readable']);

        $valid = $rule->validate();
        $this->assertFalse($valid);
        $this->assertNotEmpty($rule->getMessage());
        $this->assertStringContainsStringIgnoringCase('established and readable', $rule->getMessage());

        $rule = new ProhibitedWordsInContentRule()
            ->setDocument($document)
            ->setWords(['established', 'readable', 'long']);
        
        $valid = $rule->validate();
        $this->assertFalse($valid);
        $this->assertNotEmpty($rule->getMessage());
        $this->assertStringContainsStringIgnoringCase('established, readable and long', $rule->getMessage());
    }

    /**
     * Test whether validation posses if content has no prohibited word
     *
     * @return void
     */
    public function testValidationPassesIfContentHasNoProhibitedWords(): void
    {
        $document = new Document([
            'id'       => 1,
            'tenantId' => 1,
            'content'  => 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.',
            'metadata' => [],
        ]);

        $rule = new ProhibitedWordsInContentRule()
            ->setDocument($document)
            ->setWords(['moon']);

        $valid = $rule->validate();
        $this->assertTrue($valid);
        $this->assertNotEmpty($rule->getMessage());

        $rule = new ProhibitedWordsInContentRule()
            ->setDocument($document)
            ->setWords(['moon', 'earth']);

        $valid = $rule->validate();
        $this->assertTrue($valid);
        $this->assertNotEmpty($rule->getMessage());
    }
}