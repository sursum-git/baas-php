<?php

namespace App\Dto\Statement;

use App\Enum\Environment;
use App\Enum\StatementBank;

final class StatementResult
{
    public bool $success = false;
    public StatementBank $bank = StatementBank::BANCO_DO_BRASIL;
    public Environment $environment = Environment::HOMOLOGACAO;
    public int $statusCode = 0;
    public int $page = 0;
    public int $pageSize = 0;
    public int $totalPages = 0;
    public int $totalRecords = 0;
    public ?StatementBalance $balances = null;
    /** @var StatementEntry[] */
    public array $entries = [];
    /** @var array<int|string, mixed> */
    public array $errors = [];
    /** @var array<string, mixed> */
    public array $providerPayload = [];
    public ?string $rawBody = null;

    /**
     * @param StatementEntry[] $entries
     * @param array<int|string, mixed> $errors
     * @param array<string, mixed> $providerPayload
     */
    public static function build(
        bool $success,
        StatementBank $bank,
        Environment $environment,
        int $statusCode,
        int $page = 0,
        int $pageSize = 0,
        int $totalPages = 0,
        int $totalRecords = 0,
        ?StatementBalance $balances = null,
        array $entries = [],
        array $errors = [],
        array $providerPayload = [],
        ?string $rawBody = null,
    ): self {
        $result = new self();
        $result->success = $success;
        $result->bank = $bank;
        $result->environment = $environment;
        $result->statusCode = $statusCode;
        $result->page = $page;
        $result->pageSize = $pageSize;
        $result->totalPages = $totalPages;
        $result->totalRecords = $totalRecords;
        $result->balances = $balances;
        $result->entries = $entries;
        $result->errors = $errors;
        $result->providerPayload = $providerPayload;
        $result->rawBody = $rawBody;

        return $result;
    }
}
