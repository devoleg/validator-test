<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Document model
 */
class Document
{
    /**
     * @var int|null Document ID
     */
    public ?int $id = null;

    /**
     * @var int|null Owner tenant ID
     */
    public ?int $tenantId = null;

    /**
     * @var string Content
     */
    public string $content = '';

    /**
     * @var array Metadata properties
     */
    public array $metadata = [];

    /**
     * Constructor
     *
     * @param array{
     *      id?: int|null,
     *      tenantId?: int|null,
     *      content?: string,
     *      metadata?: array<string, mixed>|empty
     * } $properties
     */
    public function __construct(array $properties = [])
    {
        foreach (['id', 'tenantId', 'content', 'metadata'] as $property) {
            if (isset($properties[$property])) {
                $this->$property = $properties[$property];
            }
        }
    }
}