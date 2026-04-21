<?php

namespace App\Dto\Payments;

class PaymentLotRequest
{
    public ?int $id = null;
    public ?int $numeroRequisicao = null;
    public ?int $codigoContrato = null;
    public ?int $agencia = null;
    public ?int $conta = null;
    public ?string $digitoConta = null;
    public ?int $numeroAgenciaDebito = null;
    public ?int $numeroContaCorrenteDebito = null;
    public ?string $digitoVerificadorContaCorrenteDebito = null;
}
