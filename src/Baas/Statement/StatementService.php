<?php

namespace App\Baas\Statement;

use App\ApiResource\StatementConsultInput;
use App\Dto\Statement\StatementResult;
use App\Enum\StatementBank;

final class StatementService
{
    public function __construct(
        private readonly BancoDoBrasilStatementService $bancoDoBrasil,
        private readonly InterStatementService $inter,
        private readonly SicoobStatementService $sicoob,
    ) {
    }

    public function consult(StatementConsultInput $input): StatementResult
    {
        return match ($input->bank) {
            StatementBank::BANCO_DO_BRASIL => $this->bancoDoBrasil->consult($input),
            StatementBank::INTER => $this->inter->consult($input),
            StatementBank::SICOOB => $this->sicoob->consult($input),
        };
    }
}
