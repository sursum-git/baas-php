<?php

namespace App\ApiResource\Payments;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\MediaType;
use ApiPlatform\OpenApi\Model\Operation as OpenApiOperation;
use ApiPlatform\OpenApi\Model\RequestBody;
use ApiPlatform\OpenApi\Model\Response;
use App\Dto\GatewayResult;
use App\Dto\Payments\GuideBarCodeLotRequest;
use App\State\BbPaymentProcessor;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'PagamentoBBGuiaCodigoBarras',
    operations: [
        new Post(
            uriTemplate: '/pagamentos/bb/guias-codigo-barras/lotes',
            name: 'bb_guia_submit',
            processor: BbPaymentProcessor::class,
            output: GatewayResult::class,
            openapi: new OpenApiOperation(
                summary: 'Enviar lote de guias com código de barras BB',
                responses: [
                    '201' => new Response(
                        description: 'Lote de guias enviado com sucesso.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(example: [
                                'success' => true,
                                'provider' => 'bb',
                                'operation' => 'bb_guia_submit',
                                'environment' => 'homologacao',
                                'statusCode' => 201,
                                'data' => ['status' => 'criado', 'id' => 'lote-guia-1'],
                                'errors' => [],
                                'rawBody' => '{"status":"criado","id":"lote-guia-1"}',
                            ]),
                        ]),
                    ),
                ],
                requestBody: new RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => new MediaType(examples: new \ArrayObject([
                            'default' => [
                                'summary' => 'Lote de guias com código de barras',
                                'value' => [
                                    'environment' => 'homologacao',
                                    'clientId' => 'seu-client-id',
                                    'clientSecret' => 'seu-client-secret',
                                    'developerApplicationKey' => 'sua-dev-app-key',
                                    'payload' => [
                                        'codigoContrato' => 123,
                                        'lancamentos' => [[
                                            'codigoBarras' => '85870000001512340123456789012345678901234567',
                                            'dataPagamento' => '2026-04-21',
                                            'valorPagamento' => 15.25,
                                            'numeroDocumentoDebito' => 789,
                                            'descricaoPagamento' => 'Guia teste',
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
            uriTemplate: '/pagamentos/bb/guias-codigo-barras/lotes/consultar',
            name: 'bb_guia_get_lot',
            processor: BbPaymentProcessor::class,
            output: GatewayResult::class,
            openapi: new OpenApiOperation(
                summary: 'Consultar lote de guias com código de barras BB',
                responses: [
                    '200' => new Response(
                        description: 'Lote de guias consultado com sucesso.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(example: [
                                'success' => true,
                                'provider' => 'bb',
                                'operation' => 'bb_guia_get_lot',
                                'environment' => 'homologacao',
                                'statusCode' => 200,
                                'data' => ['numeroRequisicao' => 456, 'codigoEstado' => 1],
                                'errors' => [],
                                'rawBody' => '{"numeroRequisicao":456,"codigoEstado":1}',
                            ]),
                        ]),
                    ),
                ],
                requestBody: new RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => new MediaType(examples: new \ArrayObject([
                            'default' => [
                                'summary' => 'Consulta de lote',
                                'value' => [
                                    'environment' => 'homologacao',
                                    'clientId' => 'seu-client-id',
                                    'clientSecret' => 'seu-client-secret',
                                    'developerApplicationKey' => 'sua-dev-app-key',
                                    'id' => 'lote-guia-123',
                                ],
                            ],
                        ])),
                    ]),
                ),
            ),
        ),
        new Post(
            uriTemplate: '/pagamentos/bb/guias-codigo-barras/pagamentos/consultar',
            name: 'bb_guia_get_payment',
            processor: BbPaymentProcessor::class,
            output: GatewayResult::class,
            openapi: new OpenApiOperation(
                summary: 'Consultar pagamento específico de guia com código de barras BB',
                responses: [
                    '200' => new Response(
                        description: 'Pagamento de guia consultado com sucesso.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(example: [
                                'success' => true,
                                'provider' => 'bb',
                                'operation' => 'bb_guia_get_payment',
                                'environment' => 'homologacao',
                                'statusCode' => 200,
                                'data' => ['codigoPagamento' => 987, 'nomeBeneficiario' => 'Prefeitura'],
                                'errors' => [],
                                'rawBody' => '{"codigoPagamento":987,"nomeBeneficiario":"Prefeitura"}',
                            ]),
                        ]),
                    ),
                ],
                requestBody: new RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => new MediaType(examples: new \ArrayObject([
                            'default' => [
                                'summary' => 'Consulta de pagamento',
                                'value' => [
                                    'environment' => 'homologacao',
                                    'clientId' => 'seu-client-id',
                                    'clientSecret' => 'seu-client-secret',
                                    'developerApplicationKey' => 'sua-dev-app-key',
                                    'id' => 'pag-guia-123',
                                ],
                            ],
                        ])),
                    ]),
                ),
            ),
        ),
    ],
)]
final class GuiaCodigoBarrasBatchInput extends AbstractBbPaymentInput
{
    #[Assert\Valid]
    public ?GuideBarCodeLotRequest $payload = null;
}
