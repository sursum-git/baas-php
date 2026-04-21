<?php

namespace App\Dto\Payments;

final class GpsEntryRequest
{
    public ?string $dataPagamento = null;
    public ?float $valorPagamento = null;
    public ?int $numeroDocumentoDebito = null;
    public ?string $codigoSeuDocumento = null;
    public ?string $textoDescricaoPagamento = null;
    public ?int $codigoReceitaTributoGuiaPrevidenciaSocial = null;
    public ?int $mesAnoCompetenciaGuiaPrevidenciaSocial = null;
    public int|string|null $codigoTipoContribuinteGuiaPrevidenciaSocial = null;
    public ?int $numeroIdentificacaoContribuinteGuiaPrevidenciaSocial = null;
    public ?string $codigoIdentificadorTributoGuiaPrevidenciaSocial = null;
    public ?float $valorPrevistoInstNacSeguridadeSocialGuiaPrevidenciaSocial = null;
    public ?float $valorOutroEntradaGuiaPrevidenciaSocial = null;
    public ?float $valorAtualizacaoMonetarioGuiaPrevidenciaSocial = null;
}
