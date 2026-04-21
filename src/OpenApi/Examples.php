<?php

namespace App\OpenApi;

use ApiPlatform\OpenApi\Model\MediaType;
use ApiPlatform\OpenApi\Model\RequestBody;

final class Examples
{
    /**
     * @param array<string, array<string, mixed>> $examples
     */
    public static function requestBody(array $examples, string $description = '', bool $required = true): RequestBody
    {
        $content = new \ArrayObject([
            'application/json' => new MediaType(examples: new \ArrayObject($examples)),
            'application/ld+json' => new MediaType(examples: new \ArrayObject($examples)),
        ]);

        return new RequestBody(
            description: $description,
            content: $content,
            required: $required,
        );
    }

    /**
     * @param array<string, mixed> $value
     * @return array<string, mixed>
     */
    public static function item(string $summary, array $value): array
    {
        return [
            'summary' => $summary,
            'value' => $value,
        ];
    }
}
