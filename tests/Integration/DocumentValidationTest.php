<?php

declare(strict_types=1);

namespace Test\Integration;

use App\Components\Validation\DocumentValidator;
use App\Components\Validation\ValidationRulesFactory;
use App\Components\Validation\Rules\Document\MaximumSizeRule;
use App\Components\Validation\Rules\Document\MinimumSizeRule;
use App\Components\Validation\Rules\Document\ProhibitedWordsInContentRule;
use App\Components\Validation\Rules\Document\RequiredMetadataFieldsRule;
use App\Models\Document;
use App\Models\TenantValidationRule;
use Test\TestCase;

class DocumentValidationTest extends TestCase
{
    /**
     * Setup for tests
     * 
     * @return void
     */
    public function setUp(): void
    {
        (ValidationRulesFactory::getInstance())
            ->set('document_maximum_size', MaximumSizeRule::class)
            ->set('document_minimum_size', MinimumSizeRule::class)
            ->set('document_required_metadata_fields', RequiredMetadataFieldsRule::class)
            ->set('document_prohibited_words_in_content', ProhibitedWordsInContentRule::class);
    }

    /**
     * Test whether the document validation fails
     * 
     * @return void
     */
    public function testDocumentFailsValidation(): void
    {
        $documents = $this->getDocuments([1, 2, 4]);
        
        $rules = $this->getRules([0, 1, 2, 3]);
        
        foreach ($documents as $document) {
            $validator = new DocumentValidator($document);
            $documentRules = array_map(
                fn ($rule) => (ValidationRulesFactory::getInstance())->modelConvert($rule)->setDocument($document),
                $rules
            );
            $validationResult = $validator->validate($documentRules);

            $this->assertFalse($validationResult->isValid);
            $this->assertNotEmpty($validationResult->errors);
        }
    }

    /**
     * Test whether the document validation passes
     * 
     * @return void
     */
    public function testDocumentPassesValidation(): void
    {
        $documents = $this->getDocuments([2, 4]);

        $rules = $this->getRules([1, 4]);

        foreach ($documents as $document) {
            $validator = new DocumentValidator($document);
            $documentRules = array_map(
                fn ($rule) => (ValidationRulesFactory::getInstance())->modelConvert($rule)->setDocument($document),
                $rules
            );
            $validationResult = $validator->validate($documentRules);

            $this->assertTrue($validationResult->isValid);
        }
    }

    /**
     * Get documents by requested IDs
     * 
     * @param list<int> $ids IDs list
     * @return list<Document> Filtered documents
     */
    public function getDocuments(array $ids = []): array
    {
        $documents = [
            new Document([
                'id'       => 1,
                'tenantId' => 1,
                'content'  => 'Draft',
                'metadata' => ['mimeType' => 'application/pdf'],
            ]),
            new Document([
                'id'       => 2,
                'tenantId' => 1,
                'content'  => 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.',
                'metadata' => ['mimeType' => 'text/plain'],
            ]),
            new Document([
                'id'       => 3,
                'tenantId' => 1,
                'content'  => 'Example document',
                'metadata' => ['mimeType' => 'application/pdf'],
            ]),
            new Document([
                'id'       => 4,
                'tenantId' => 1,
                'content'  => 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.',
                'metadata' => [],
            ]),
        ];
        if (empty($ids)) {
            return $documents;
        }
        return array_filter($documents, fn ($document) => in_array($document->id, $ids));
    }

    /**
     * Get rules by items index
     * 
     * @param list<int> $indexes Array indexes list
     * @return list<TenantValidationRule> Filtered rules
     */
    public function getRules(array $indexes = []): array
    {
        $rules = [
            new TenantValidationRule([
                'tenantId' => 1,
                'context'  => 'document',
                'rule'     => 'document_maximum_size',
                'params'   => ['maximumSize' => 100],
            ]),
            new TenantValidationRule([
                'tenantId' => 1,
                'context'  => 'document',
                'rule'     => 'document_minimum_size',
                'params'   => ['minimumSize' => 10],
            ]),
            new TenantValidationRule([
                'tenantId' => 1,
                'context'  => 'document',
                'rule'     => 'document_required_metadata_fields',
                'params'   => ['fields' => ['mimeType']],
            ]),
            new TenantValidationRule([
                'tenantId' => 2,
                'context'  => 'document',
                'rule'     => 'document_prohibited_words_in_content',
                'params'   => ['words' => ['established', 'reader', 'content']],
            ]),
            new TenantValidationRule([
                'tenantId' => 2,
                'context'  => 'document',
                'rule'     => 'document_prohibited_words_in_content',
                'params'   => ['words' => ['moon', 'earth']],
            ]),
        ];
        if (empty($indexes)) {
            return $rules;
        }
        return array_values(array_filter(
            $rules,
            fn ($key) => in_array($key, $indexes, true),
            ARRAY_FILTER_USE_KEY
        ));
    }
}