<?php

declare(strict_types=1);

namespace Test\Unit\Validation;

use App\Components\Validation\Rules\ValidationRuleInterface;
use App\Components\Validation\ValidationRulesFactory;
use Test\TestCase;
use stdClass;
use InvalidArgumentException;

class ValidationRulesFactoryTest extends TestCase
{
    /**
     * Test whether the factory throw InvalidArgumentException for bad rule class
     * 
     * @return void
     */
    public function testIfFactoryThrowInvalidArgumentExceptionForInvalidRuleParameter(): void
    {
        $this->expectException(InvalidArgumentException::class);
        
        (ValidationRulesFactory::getInstance())
            ->set('test_rule', stdClass::class);
    }

    /**
     * Test whether the factory successfully add new rule
     * 
     * @return void
     */
    public function testIfFactoryAddValidationRule(): void
    {
        $rule = $this->createStub(ValidationRuleInterface::class);
        $rule->method('validate')->willReturn(true);
        $rule->method('getMessage')->willReturn('');

        ValidationRulesFactory::getInstance()
            ->set('test_rule', $rule::class);

        $ruleClassName = ValidationRulesFactory::getInstance()->get('test_rule');
        $this->assertNotNull($ruleClassName);
        $this->assertSame($rule::class, $ruleClassName);
    }

    /**
     * Test whether the factory return null for unregistered rule
     * 
     * @return void
     */
    public function testIfFactoryReturnNullForUnregisteredRule(): void
    {
        $rule = $this->createStub(ValidationRuleInterface::class);
        $rule->method('validate')->willReturn(true);
        $rule->method('getMessage')->willReturn('');

        ValidationRulesFactory::getInstance()
            ->set('test_rule', $rule::class);

        $ruleClassName = ValidationRulesFactory::getInstance()->get('new_rule');
        $this->assertNull($ruleClassName);
    }
}