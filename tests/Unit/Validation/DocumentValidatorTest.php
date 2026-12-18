<?php

declare(strict_types=1);

namespace Test\Unit\Validation;

use App\Components\Validation\DocumentValidator;
use App\Components\Validation\Rules\ValidationRuleInterface;
use App\Components\Validation\ValidationResult;
use App\Components\Validation\ValidationRulesFactory;
use App\Models\Document;
use Test\TestCase;

class DocumentValidatorTest extends TestCase
{
    /**
     * Test whether the Document validator return expected invalid result
     * 
     * @return void
     */
    public function testValidatorReturnNotValidResult(): void
    {
        $rule = $this->mockRule(false, 'Test error');
        
        (ValidationRulesFactory::getInstance())
            ->set('test_rule', $rule::class);

        $document = $this->createDocument();

        $validator = new DocumentValidator($document);
        $validationResult = $validator->validate([$rule]);
        
        $this->assertFalse($validationResult->isValid);
        $this->assertEquals(['Test error'], $validationResult->errors);
    }

    /**
     * Test whether the Document validator return expected valid result
     *
     * @return void
     */
    public function testValidatorReturnValidResult(): void
    {
        $rule = $this->mockRule(true);

        $document = $this->createDocument();

        $validator = new DocumentValidator($document);
        $validationResult = $validator->validate([$rule]);

        $this->assertTrue($validationResult->isValid);
    }

    /**
     * Create document for test
     * 
     * @return Document
     */
    public function createDocument(): Document
    {
        return new Document([
            'id'       => 1,
            'tenantId' => 1,
            'content'  => 'Example document.',
            'metadata' => ['attribute' => 'value'],
        ]);
    }

    /**
     * Mock the rule for test
     * 
     * @param bool $isValid IsValid rule attribute value
     * @param string $message message rule attribute
     * @return ValidationRuleInterface
     */
    public function mockRule(bool $isValid, string $message = ''): ValidationRuleInterface
    {
        $rule = $this->createStub(ValidationRuleInterface::class);
        $rule->method('validate')->willReturn($isValid);
        $rule->method('getMessage')->willReturn($message);

        (ValidationRulesFactory::getInstance())
            ->set('test_rule', $rule::class);
        
        return $rule;
    }
}