<?php

namespace App\Dto\Payments;

final class GuideBarCodeEntryRequest
{
    public ?string $codigoBarras = null;
    public ?string $dataPagamento = null;
    public ?float $valorPagamento = null;
    public ?int $numeroDocumentoDebito = null;
    public ?string $codigoSeuDocumento = null;
    public ?string $descricaoPagamento = null;
}
