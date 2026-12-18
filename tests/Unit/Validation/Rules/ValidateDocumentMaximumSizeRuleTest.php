<?php

declare(strict_types=1);

namespace Test\Unit\Validation\Rules;

use App\Components\Validation\Rules\Document\MaximumSizeRule;
use App\Models\Document;
use Error;
use Test\TestCase;

class ValidateDocumentMaximumSizeRuleTest extends TestCase
{
    /**
     * Tests whether validation throws an error if document is not set
     * 
     * @return void
     */
    public function testValidationThrowsErrorIfDocumentIsNotSet(): void
    {
        $this->expectException(Error::class);
        
        $rule = new MaximumSizeRule();
        $valid = $rule->validate();
    }

    /**
     * Tests whether validation throws an error if maximum size parameter is not set
     *
     * @return void
     */
    public function testValidationThrowsErrorIfMaximumSizeParameterIsNotSet(): void
    {
        $this->expectException(Error::class);

        $rule = new MaximumSizeRule();
        $valid = $rule->validate();
    }

    /**
     * Test whether validation fails if document size is greater than limit
     * 
     * @return void
     */
    public function testValidationFailsIfDocumentSizeIsGreaterThanLimit(): void
    {
        $document = new Document([
            'id'       => 1,
            'tenantId' => 1,
            'content'  => 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.',
            'metadata' => [],
        ]);
        
        $rule = new MaximumSizeRule()
            ->setDocument($document)
            ->setMaximumSize(100);
            
        $valid = $rule->validate();
        $this->assertFalse($valid);
        $this->assertNotEmpty($rule->getMessage());
    }

    /**
     * Test whether validation passes if document size is less than limit
     *
     * @return void
     */
    public function testValidationPassesIfDocumentSizeIsLessThanLimit(): void
    {
        $document = new Document([
            'id'       => 1,
            'tenantId' => 1,
            'content'  => 'Example document.',
            'metadata' => [],
        ]);

        $rule = new MaximumSizeRule()
            ->setDocument($document)
            ->setMaximumSize(100);

        $valid = $rule->validate();
        $this->assertTrue($valid);
    }

    /**
     * Test whether validation passes if document size is equal than limit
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

        $rule = new MaximumSizeRule()
            ->setDocument($document)
            ->setMaximumSize(17);

        $valid = $rule->validate();
        $this->assertTrue($valid);
    }
}