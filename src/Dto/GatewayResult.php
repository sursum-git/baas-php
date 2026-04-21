<?php

namespace App\Dto;

use App\Enum\Environment;

final class GatewayResult
{
    public bool $success = false;
    public string $provider = 'bb';
    public string $operation = '';
    public Environment $environment = Environment::HOMOLOGACAO;
    public int $statusCode = 0;
    /** @var array<string, mixed> */
    public array $data = [];
    /** @var array<int|string, mixed> */
    public array $errors = [];
    public ?string $rawBody = null;

    /**
     * @param array<string, mixed> $data
     * @param array<int|string, mixed> $errors
     */
    public static function build(
        bool $success,
        string $provider,
        string $operation,
        Environment $environment,
        int $statusCode,
        array $data = [],
        array $errors = [],
        ?string $rawBody = null,
    ): self {
        $result = new self();
        $result->success = $success;
        $result->provider = $provider;
        $result->operation = $operation;
        $result->environment = $environment;
        $result->statusCode = $statusCode;
        $result->data = $data;
        $result->errors = $errors;
        $result->rawBody = $rawBody;

        return $result;
    }
}
