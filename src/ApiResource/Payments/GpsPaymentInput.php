<?php

namespace App\ApiResource\Payments;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\MediaType;
use ApiPlatform\OpenApi\Model\Operation as OpenApiOperation;
use ApiPlatform\OpenApi\Model\RequestBody;
use ApiPlatform\OpenApi\Model\Response;
use App\Dto\GatewayResult;
use App\Dto\Payments\GpsLotRequest;
use App\State\BbPaymentProcessor;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'PagamentoBBGps',
    operations: [
        new Post(
            uriTemplate: '/pagamentos/bb/gps',
            name: 'bb_gps_submit',
            processor: BbPaymentProcessor::class,
            output: GatewayResult::class,
            openapi: new OpenApiOperation(
                summary: 'Enviar lote GPS BB',
                responses: [
                    '201' => new Response(
                        description: 'Lote GPS enviado com sucesso.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(example: [
                                'success' => true,
                                'provider' => 'bb',
                                'operation' => 'bb_gps_submit',
                                'environment' => 'homologacao',
                                'statusCode' => 201,
                                'data' => ['id' => 'gps-1', 'status' => 'criado'],
                                'errors' => [],
                                'rawBody' => '{"id":"gps-1","status":"criado"}',
                            ]),
                        ]),
                    ),
                ],
                requestBody: new RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => new MediaType(examples: new \ArrayObject([
                            'default' => [
                                'summary' => 'Lote GPS',
                                'value' => [
                                    'environment' => 'homologacao',
                                    'clientId' => 'seu-client-id',
                                    'clientSecret' => 'seu-client-secret',
                                    'developerApplicationKey' => 'sua-dev-app-key',
                                    'payload' => [
                                        'codigoContrato' => 123,
                                        'lancamentos' => [[
                                            'dataPagamento' => '2026-04-21',
                                            'valorPagamento' => 85.90,
                                            'numeroDocumentoDebito' => 456789,
                                            'codigoReceitaTributoGuiaPrevidenciaSocial' => 2100,
                                            'mesAnoCompetenciaGuiaPrevidenciaSocial' => 202604,
                                            'numeroIdentificacaoContribuinteGuiaPrevidenciaSocial' => 123456789,
                                            'valorPrevistoInstNacSeguridadeSocialGuiaPrevidenciaSocial' => 80.00,
                                        ]],
                                    ],
                                ],
                            ],
                        ])),
                    ]),
                ),
            ),
        ),
        new Post(
            uriTemplate: '/pagamentos/bb/gps/lotes/consultar',
            name: 'bb_gps_get_lot',
            processor: BbPaymentProcessor::class,
            output: GatewayResult::class,
            openapi: new OpenApiOperation(
                summary: 'Consultar lote GPS BB',
                responses: [
                    '200' => new Response(
                        description: 'Lote GPS consultado com sucesso.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(example: [
                                'success' => true,
                                'provider' => 'bb',
                                'operation' => 'bb_gps_get_lot',
                                'environment' => 'homologacao',
                                'statusCode' => 200,
                                'data' => ['numeroRequisicao' => 3, 'codigoEstadoRequisicao' => 1],
                                'errors' => [],
                                'rawBody' => '{"numeroRequisicao":3,"codigoEstadoRequisicao":1}',
                            ]),
                        ]),
                    ),
                ],
                requestBody: new RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => new MediaType(examples: new \ArrayObject([
                            'default' => [
                                'summary' => 'Consulta de lote GPS',
                                'value' => [
                                    'environment' => 'homologacao',
                                    'clientId' => 'seu-client-id',
                                    'clientSecret' => 'seu-client-secret',
                                    'developerApplicationKey' => 'sua-dev-app-key',
                                    'id' => 'lote-gps-123',
                                ],
                            ],
                        ])),
                    ]),
                ),
            ),
        ),
        new Post(
            uriTemplate: '/pagamentos/bb/gps/pagamentos/consultar',
            name: 'bb_gps_get_payment',
            processor: BbPaymentProcessor::class,
            output: GatewayResult::class,
            openapi: new OpenApiOperation(
                summary: 'Consultar pagamento específico GPS BB',
                responses: [
                    '200' => new Response(
                        description: 'Pagamento GPS consultado com sucesso.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(example: [
                                'success' => true,
                                'provider' => 'bb',
                                'operation' => 'bb_gps_get_payment',
                                'environment' => 'homologacao',
                                'statusCode' => 200,
                                'data' => ['codigoIdentificadorPagamento' => 12, 'nomeConvenente' => 'INSS'],
                                'errors' => [],
                                'rawBody' => '{"codigoIdentificadorPagamento":12,"nomeConvenente":"INSS"}',
                            ]),
                        ]),
                    ),
                ],
                requestBody: new RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => new MediaType(examples: new \ArrayObject([
                            'default' => [
                                'summary' => 'Consulta de pagamento GPS',
                                'value' => [
                                    'environment' => 'homologacao',
                                    'clientId' => 'seu-client-id',
                                    'clientSecret' => 'seu-client-secret',
                                    'developerApplicationKey' => 'sua-dev-app-key',
                                    'id' => 'pag-gps-123',
                                ],
                            ],
                        ])),
                    ]),
                ),
            ),
        ),
    ],
)]
final class GpsPaymentInput extends AbstractBbPaymentInput
{
    #[Assert\Valid]
    public ?GpsLotRequest $payload = null;
}
