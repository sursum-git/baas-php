<?php

namespace App\Dto\Payments;

final class GruEntryRequest
{
    public ?string $codigoBarras = null;
    public ?string $dataVencimento = null;
    public ?string $dataPagamento = null;
    public ?float $valorPagamento = null;
    public ?int $numeroDocumentoDebito = null;
    public ?string $textoPagamento = null;
    public ?string $numeroReferencia = null;
    public ?int $mesAnoCompetencia = null;
    public ?int $idContribuinte = null;
    public ?float $valorPrincipal = null;
    public ?float $valorDesconto = null;
    public ?float $valorOutraDeducao = null;
    public ?float $valorMulta = null;
    public ?float $valorJuroEncargo = null;
    public ?float $valorOutroAcrescimo = null;
}
