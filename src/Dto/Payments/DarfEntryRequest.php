<?php

namespace App\Dto\Payments;

final class DarfEntryRequest
{
    public ?string $dataPagamento = null;
    public ?float $valorPagamento = null;
    public ?int $numeroDocumentoDebito = null;
    public ?string $codigoSeuDocumento = null;
    public ?string $textoDescricaoPagamento = null;
    public ?int $codigoReceitaTributo = null;
    public int|string|null $codigoTipoContribuinte = null;
    public ?int $numeroIdentificacaoContribuinte = null;
    public ?string $codigoIdentificadorTributo = null;
    public ?string $dataApuracao = null;
    public ?string $numeroReferencia = null;
    public ?float $valorPrincipal = null;
    public ?float $valorMulta = null;
    public ?float $valorJuroEncargo = null;
    public ?string $dataVencimento = null;
}
