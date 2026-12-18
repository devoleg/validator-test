<?php

declare(strict_types=1);

namespace Test\Unit\Validation\Rules;

use App\Components\Validation\Rules\Document\MinimumSizeRule;
use App\Models\Document;
use Error;
use Test\TestCase;

class ValidateDocumentMinimumSizeRuleTest extends TestCase
{
    /**
     * Tests whether validation throws an error if document is not set
     * 
     * @return void
     */
    public function testValidationThrowsErrorIfDocumentIsNotSet(): void
    {
        $this->expectException(Error::class);
        
        $rule = new MinimumSizeRule();
        $valid = $rule->validate();
    }

    /**
     * Tests whether validation throws an error if minimum size parameter is not set
     *
     * @return void
     */
    public function testValidationThrowsErrorIfMinimumSizeParameterIsNotSet(): void
    {
        $this->expectException(Error::class);

        $rule = new MinimumSizeRule();
        $valid = $rule->validate();
    }

    /**
     * Test whether validation fails if document size is less than limit
     * 
     * @return void
     */
    public function testValidationFailsIfDocumentSizeIsLessThanLimit(): void
    {
        $document = new Document([
            'id'       => 1,
            'tenantId' => 1,
            'content'  => 'Example',
            'metadata' => [],
        ]);
        
        $rule = new MinimumSizeRule()
            ->setDocument($document)
            ->setMinimumSize(10);
            
        $valid = $rule->validate();
        $this->assertFalse($valid);
        $this->assertNotEmpty($rule->getMessage());
    }

    /**
     * Test whether validation passes if document size is greater than limit
     *
     * @return void
     */
    public function testValidationPassesIfDocumentSizeIsGreaterThanLimit(): void
    {
        $document = new Document([
            'id'       => 1,
            'tenantId' => 1,
            'content'  => 'Example document.',
            'metadata' => [],
        ]);

        $rule = new MinimumSizeRule()
            ->setDocument($document)
            ->setMinimumSize(10);

        $valid = $rule->validate();
        $this->assertTrue($valid);
    }

    /**
     * Test whether validation passes if document size equal than limit
     *
     * @return void
     */
    public function testValidationPassesIfDocumentSizeIsEqualThanLimit(): void
    {
        $document = new Document([
            'id'       => 1,
            'tenantId' => 1,
            'content'  => 'Example document.',
            'metadata' => [],
        ]);

        $rule = new MinimumSizeRule()
            ->setDocument($document)
            ->setMinimumSize(17);

        $valid = $rule->validate();
        $this->assertTrue($valid);
    }
}