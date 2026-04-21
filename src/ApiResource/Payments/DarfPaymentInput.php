<?php

namespace App\ApiResource\Payments;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\MediaType;
use ApiPlatform\OpenApi\Model\Operation as OpenApiOperation;
use ApiPlatform\OpenApi\Model\RequestBody;
use ApiPlatform\OpenApi\Model\Response;
use App\Dto\GatewayResult;
use App\Dto\Payments\DarfLotRequest;
use App\State\BbPaymentProcessor;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'PagamentoBBDarf',
    operations: [
        new Post(
            uriTemplate: '/pagamentos/bb/darf',
            name: 'bb_darf_submit',
            processor: BbPaymentProcessor::class,
            output: GatewayResult::class,
            openapi: new OpenApiOperation(
                summary: 'Enviar lote DARF BB',
                responses: [
                    '201' => new Response(
                        description: 'Lote DARF enviado com sucesso.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(example: [
                                'success' => true,
                                'provider' => 'bb',
                                'operation' => 'bb_darf_submit',
                                'environment' => 'homologacao',
                                'statusCode' => 201,
                                'data' => ['id' => 'darf-1', 'status' => 'criado'],
                                'errors' => [],
                                'rawBody' => '{"id":"darf-1","status":"criado"}',
                            ]),
                        ]),
                    ),
                ],
                requestBody: new RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => new MediaType(examples: new \ArrayObject([
                            'default' => [
                                'summary' => 'Lote DARF',
                                'value' => [
                                    'environment' => 'homologacao',
                                    'clientId' => 'seu-client-id',
                                    'clientSecret' => 'seu-client-secret',
                                    'developerApplicationKey' => 'sua-dev-app-key',
                                    'payload' => [
                                        'codigoContrato' => 123,
                                        'lancamentos' => [[
                                            'dataPagamento' => '2026-04-21',
                                            'valorPagamento' => 120.75,
                                            'numeroDocumentoDebito' => 456789,
                                            'codigoReceitaTributo' => 5952,
                                            'codigoIdentificadorTributo' => 'PERIODO',
                                            'numeroReferencia' => '202604',
                                            'valorPrincipal' => 100.00,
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
            uriTemplate: '/pagamentos/bb/darf/lotes/consultar',
            name: 'bb_darf_get_lot',
            processor: BbPaymentProcessor::class,
            output: GatewayResult::class,
            openapi: new OpenApiOperation(
                summary: 'Consultar lote DARF BB',
                responses: [
                    '200' => new Response(
                        description: 'Lote DARF consultado com sucesso.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(example: [
                                'success' => true,
                                'provider' => 'bb',
                                'operation' => 'bb_darf_get_lot',
                                'environment' => 'homologacao',
                                'statusCode' => 200,
                                'data' => ['id' => 2, 'quantidadeTotal' => 1],
                                'errors' => [],
                                'rawBody' => '{"id":2,"quantidadeTotal":1}',
                            ]),
                        ]),
                    ),
                ],
                requestBody: new RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => new MediaType(examples: new \ArrayObject([
                            'default' => [
                                'summary' => 'Consulta de lote DARF',
                                'value' => [
                                    'environment' => 'homologacao',
                                    'clientId' => 'seu-client-id',
                                    'clientSecret' => 'seu-client-secret',
                                    'developerApplicationKey' => 'sua-dev-app-key',
                                    'id' => 'lote-darf-123',
                                ],
                            ],
                        ])),
                    ]),
                ),
            ),
        ),
        new Post(
            uriTemplate: '/pagamentos/bb/darf/pagamentos/consultar',
            name: 'bb_darf_get_payment',
            processor: BbPaymentProcessor::class,
            output: GatewayResult::class,
            openapi: new OpenApiOperation(
                summary: 'Consultar pagamento específico DARF BB',
                responses: [
                    '200' => new Response(
                        description: 'Pagamento DARF consultado com sucesso.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(example: [
                                'success' => true,
                                'provider' => 'bb',
                                'operation' => 'bb_darf_get_payment',
                                'environment' => 'homologacao',
                                'statusCode' => 200,
                                'data' => ['codigoIdentificadorPagamento' => 11, 'textoDescricao' => 'DARF pago'],
                                'errors' => [],
                                'rawBody' => '{"codigoIdentificadorPagamento":11,"textoDescricao":"DARF pago"}',
                            ]),
                        ]),
                    ),
                ],
                requestBody: new RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => new MediaType(examples: new \ArrayObject([
                            'default' => [
                                'summary' => 'Consulta de pagamento DARF',
                                'value' => [
                                    'environment' => 'homologacao',
                                    'clientId' => 'seu-client-id',
                                    'clientSecret' => 'seu-client-secret',
                                    'developerApplicationKey' => 'sua-dev-app-key',
                                    'id' => 'pag-darf-123',
                                ],
                            ],
                        ])),
                    ]),
                ),
            ),
        ),
    ],
)]
final class DarfPaymentInput extends AbstractBbPaymentInput
{
    #[Assert\Valid]
    public ?DarfLotRequest $payload = null;
}
