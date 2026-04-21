<?php

namespace App\Dto\Statement;

final class StatementEntry
{
    public ?string $identifier = null;
    public ?string $documentNumber = null;
    public ?string $postingDate = null;
    public ?string $movementDate = null;
    public ?string $operationType = null;
    public ?string $description = null;
    public ?string $complementaryInfo = null;
    public ?float $amount = null;
    public ?string $counterpartyDocument = null;
}
