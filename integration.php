<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Components\Validation\DocumentValidator;
use App\Components\Validation\ValidationRulesFactory;
use App\Components\Validation\Rules\Document\MaximumSizeRule;
use App\Components\Validation\Rules\Document\MinimumSizeRule;
use App\Components\Validation\Rules\Document\RequiredMetadataFieldsRule;
use App\Components\Validation\Rules\Document\ProhibitedWordsInContentRule;
use App\Models\Document;
use App\Models\TenantValidationRule;

(ValidationRulesFactory::getInstance())
    ->set('document_maximum_size', MaximumSizeRule::class)
    ->set('document_minimum_size', MinimumSizeRule::class)
    ->set('document_required_metadata_fields', RequiredMetadataFieldsRule::class)
    ->set('document_prohibited_words_in_content', ProhibitedWordsInContentRule::class);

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
        'tenantId' => 2,
        'content'  => 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.',
        'metadata' => [],
    ]),
];

$rules = [
    1 => [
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
    ],
    2 => [
        new TenantValidationRule([
            'tenantId' => 2,
            'context'  => 'document',
            'rule'     => 'document_prohibited_words_in_content',
            'params'   => ['words' => ['established', 'reader', 'content']],
        ]),
    ]
];

foreach ($documents as $document) {
    $validator = new DocumentValidator($document);
    $documentRules = array_map(
        fn ($rule) => (ValidationRulesFactory::getInstance())->modelConvert($rule)->setDocument($document),
        $rules[$document->tenantId]
    );
    $validationResult = $validator->validate($documentRules);
    
    echo "Document: {$document->id}\n";
    echo "  Is: valid: " . ($validationResult->isValid ? 'Yes' : 'No') . "\n";
    if (!$validationResult->isValid) {
        echo "  Errors: " . implode(' ', $validationResult->errors) . "\n";
    }
    echo "\n";
}