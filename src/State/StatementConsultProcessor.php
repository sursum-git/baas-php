<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\ApiResource\StatementConsultInput;
use App\Baas\Statement\StatementService;
use App\Dto\Statement\StatementResult;
use App\Enum\StatementBank;

final class StatementConsultProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly StatementService $statementService,
    ) {
    }

    /**
     * @param StatementConsultInput $data
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): StatementResult
    {
        if (!$data instanceof StatementConsultInput) {
            throw new \LogicException('Payload inválido para consulta de extrato.');
        }

        if ($data->bank !== StatementBank::INTER && ($data->agency === null || trim($data->agency) === '')) {
            return StatementResult::build(
                false,
                $data->bank,
                $data->environment,
                422,
                errors: [['message' => 'O campo agency é obrigatório para o banco informado.']],
            );
        }

        if ($data->bank === StatementBank::BANCO_DO_BRASIL && ($data->developerApplicationKey === null || trim($data->developerApplicationKey) === '')) {
            return StatementResult::build(
                false,
                $data->bank,
                $data->environment,
                422,
                errors: [['message' => 'developerApplicationKey é obrigatório para extrato BB.']],
            );
        }

        return $this->statementService->consult($data);
    }
}
