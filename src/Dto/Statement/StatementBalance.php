<?php

namespace App\Dto\Statement;

final class StatementBalance
{
    public ?float $previous = null;
    public ?float $current = null;
    public ?float $blocked = null;
    public ?float $limit = null;
}
