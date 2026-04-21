<?php

namespace App\Dto\Payments;

final class BoletoEntryRequest
{
    public ?int $numeroDocumentoDebito = null;
    public ?string $numeroCodigoBarras = null;
    public ?string $dataPagamento = null;
    public ?float $valorPagamento = null;
    public ?string $descricaoPagamento = null;
    public ?string $codigoSeuDocumento = null;
    public ?string $codigoNossoDocumento = null;
    public ?float $valorNominal = null;
    public ?float $valorDesconto = null;
    public ?float $valorMoraMulta = null;
    public int|string|null $codigoTipoPagador = null;
    public ?string $documentoPagador = null;
    public int|string|null $codigoTipoBeneficiario = null;
    public ?string $documentoBeneficiario = null;
    public int|string|null $codigoTipoAvalista = null;
    public ?string $documentoAvalista = null;
}
