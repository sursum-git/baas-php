<?php

namespace App\ApiResource\Payments;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\MediaType;
use ApiPlatform\OpenApi\Model\Operation as OpenApiOperation;
use ApiPlatform\OpenApi\Model\RequestBody;
use ApiPlatform\OpenApi\Model\Response;
use App\Dto\GatewayResult;
use App\Dto\Payments\GruLotRequest;
use App\State\BbPaymentProcessor;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'PagamentoBBGru',
    operations: [
        new Post(
            uriTemplate: '/pagamentos/bb/gru',
            name: 'bb_gru_submit',
            processor: BbPaymentProcessor::class,
            output: GatewayResult::class,
            openapi: new OpenApiOperation(
                summary: 'Enviar lote GRU BB',
                responses: [
                    '201' => new Response(
                        description: 'Lote GRU enviado com sucesso.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(example: [
                                'success' => true,
                                'provider' => 'bb',
                                'operation' => 'bb_gru_submit',
                                'environment' => 'homologacao',
                                'statusCode' => 201,
                                'data' => ['id' => 'gru-1', 'status' => 'criado'],
                                'errors' => [],
                                'rawBody' => '{"id":"gru-1","status":"criado"}',
                            ]),
                        ]),
                    ),
                ],
                requestBody: new RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => new MediaType(examples: new \ArrayObject([
                            'default' => [
                                'summary' => 'Lote GRU',
                                'value' => [
                                    'environment' => 'homologacao',
                                    'clientId' => 'seu-client-id',
                                    'clientSecret' => 'seu-client-secret',
                                    'developerApplicationKey' => 'sua-dev-app-key',
                                    'payload' => [
                                        'codigoContrato' => 123,
                                        'listaRequisicao' => [[
                                            'codigoBarras' => '85870000001512340123456789012345678901234567',
                                            'dataPagamento' => '2026-04-21',
                                            'valorPagamento' => 15.25,
                                            'numeroDocumentoDebito' => 123456,
                                            'textoPagamento' => 'Pagamento GRU',
                                            'numeroReferencia' => 'REF-001',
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
            uriTemplate: '/pagamentos/bb/gru/lotes/consultar',
            name: 'bb_gru_get_lot',
            processor: BbPaymentProcessor::class,
            output: GatewayResult::class,
            openapi: new OpenApiOperation(
                summary: 'Consultar lote GRU BB',
                responses: [
                    '200' => new Response(
                        description: 'Lote GRU consultado com sucesso.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(example: [
                                'success' => true,
                                'provider' => 'bb',
                                'operation' => 'bb_gru_get_lot',
                                'environment' => 'homologacao',
                                'statusCode' => 200,
                                'data' => ['id' => 1, 'quantidadeTotal' => 1],
                                'errors' => [],
                                'rawBody' => '{"id":1,"quantidadeTotal":1}',
                            ]),
                        ]),
                    ),
                ],
                requestBody: new RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => new MediaType(examples: new \ArrayObject([
                            'default' => [
                                'summary' => 'Consulta de lote GRU',
                                'value' => [
                                    'environment' => 'homologacao',
                                    'clientId' => 'seu-client-id',
                                    'clientSecret' => 'seu-client-secret',
                                    'developerApplicationKey' => 'sua-dev-app-key',
                                    'id' => 'lote-gru-123',
                                ],
                            ],
                        ])),
                    ]),
                ),
            ),
        ),
        new Post(
            uriTemplate: '/pagamentos/bb/gru/pagamentos/consultar',
            name: 'bb_gru_get_payment',
            processor: BbPaymentProcessor::class,
            output: GatewayResult::class,
            openapi: new OpenApiOperation(
                summary: 'Consultar pagamento específico GRU BB',
                responses: [
                    '200' => new Response(
                        description: 'Pagamento GRU consultado com sucesso.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(example: [
                                'success' => true,
                                'provider' => 'bb',
                                'operation' => 'bb_gru_get_payment',
                                'environment' => 'homologacao',
                                'statusCode' => 200,
                                'data' => ['idPagamento' => 10, 'nomeRecebedor' => 'Tesouro Nacional'],
                                'errors' => [],
                                'rawBody' => '{"idPagamento":10,"nomeRecebedor":"Tesouro Nacional"}',
                            ]),
                        ]),
                    ),
                ],
                requestBody: new RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => new MediaType(examples: new \ArrayObject([
                            'default' => [
                                'summary' => 'Consulta de pagamento GRU',
                                'value' => [
                                    'environment' => 'homologacao',
                                    'clientId' => 'seu-client-id',
                                    'clientSecret' => 'seu-client-secret',
                                    'developerApplicationKey' => 'sua-dev-app-key',
                                    'id' => 'pag-gru-123',
                                ],
                            ],
                        ])),
                    ]),
                ),
            ),
        ),
    ],
)]
final class GruPaymentInput extends AbstractBbPaymentInput
{
    #[Assert\Valid]
    public ?GruLotRequest $payload = null;
}
