<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\ApiResource\Payments\AbstractBbPaymentInput;
use App\Baas\Payments\BancoDoBrasilPaymentService;
use App\Dto\GatewayResult;

final class BbPaymentProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly BancoDoBrasilPaymentService $paymentService,
    ) {
    }

    /**
     * @param AbstractBbPaymentInput $data
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): GatewayResult
    {
        if (!$data instanceof AbstractBbPaymentInput) {
            throw new \LogicException('Payload inválido para pagamento BB.');
        }

        $name = $operation->getName() ?? '';

        return $this->paymentService->execute($name, $data);
    }
}
