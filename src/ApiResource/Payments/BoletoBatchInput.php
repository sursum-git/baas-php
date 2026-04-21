<?php

namespace App\ApiResource\Payments;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\MediaType;
use ApiPlatform\OpenApi\Model\Operation as OpenApiOperation;
use ApiPlatform\OpenApi\Model\RequestBody;
use ApiPlatform\OpenApi\Model\Response;
use App\Dto\GatewayResult;
use App\Dto\Payments\BoletoLotRequest;
use App\State\BbPaymentProcessor;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'PagamentoBBBoleto',
    operations: [
        new Post(
            uriTemplate: '/pagamentos/bb/boletos/lotes',
            name: 'bb_boleto_submit',
            processor: BbPaymentProcessor::class,
            output: GatewayResult::class,
            openapi: new OpenApiOperation(
                summary: 'Enviar lote de boletos BB',
                responses: [
                    '201' => new Response(
                        description: 'Lote de boletos enviado com sucesso.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(example: [
                                'success' => true,
                                'provider' => 'bb',
                                'operation' => 'bb_boleto_submit',
                                'environment' => 'homologacao',
                                'statusCode' => 201,
                                'data' => ['status' => 'criado', 'id' => 'lote-1'],
                                'errors' => [],
                                'rawBody' => '{"status":"criado","id":"lote-1"}',
                            ]),
                        ]),
                    ),
                    '422' => new Response(
                        description: 'Erro de validação.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(example: [
                                'success' => false,
                                'provider' => 'bb',
                                'operation' => 'bb_boleto_submit',
                                'environment' => 'homologacao',
                                'statusCode' => 422,
                                'data' => [],
                                'errors' => [['message' => 'O campo payload é obrigatório para esta operação.']],
                                'rawBody' => null,
                            ]),
                        ]),
                    ),
                ],
                requestBody: new RequestBody(
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => new MediaType(examples: new \ArrayObject([
                            'default' => [
                                'summary' => 'Lote de boletos',
                                'value' => [
                                    'environment' => 'homologacao',
                                    'clientId' => 'seu-client-id',
                                    'clientSecret' => 'seu-client-secret',
                                    'developerApplicationKey' => 'sua-dev-app-key',
                                    'scopes' => ['pagamentos-lote.boletos-requisicao'],
                                    'payload' => [
                                        'codigoContrato' => 123,
                                        'agencia' => 1234,
                                        'conta' => 123456,
                                        'digitoConta' => 'X',
                                        'lancamentos' => [[
                                            'numeroDocumentoDebito' => 456,
                                            'numeroCodigoBarras' => '00190500954014481606906809350314337370000000100',
                                            'dataPagamento' => '2026-04-21',
                                            'valorPagamento' => 10.5,
                                            'descricaoPagamento' => 'Pagamento boleto teste',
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
            uriTemplate: '/pagamentos/bb/boletos/lotes/consultar',
            name: 'bb_boleto_get_lot',
            processor: BbPaymentProcessor::class,
            output: GatewayResult::class,
            openapi: new OpenApiOperation(
                summary: 'Consultar lote de boletos BB',
                responses: [
                    '200' => new Response(
                        description: 'Lote de boletos consultado com sucesso.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(example: [
                                'success' => true,
                                'provider' => 'bb',
                                'operation' => 'bb_boleto_get_lot',
                                'environment' => 'homologacao',
                                'statusCode' => 200,
                                'data' => ['numeroRequisicao' => 123, 'estadoRequisicao' => 1],
                                'errors' => [],
                                'rawBody' => '{"numeroRequisicao":123,"estadoRequisicao":1}',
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
                                    'id' => 'abc123',
                                ],
                            ],
                        ])),
                    ]),
                ),
            ),
        ),
        new Post(
            uriTemplate: '/pagamentos/bb/boletos/pagamentos/consultar',
            name: 'bb_boleto_get_payment',
            processor: BbPaymentProcessor::class,
            output: GatewayResult::class,
            openapi: new OpenApiOperation(
                summary: 'Consultar pagamento específico de boleto BB',
                responses: [
                    '200' => new Response(
                        description: 'Pagamento de boleto consultado com sucesso.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(example: [
                                'success' => true,
                                'provider' => 'bb',
                                'operation' => 'bb_boleto_get_payment',
                                'environment' => 'homologacao',
                                'statusCode' => 200,
                                'data' => ['codigo' => '000', 'texto' => 'Pago'],
                                'errors' => [],
                                'rawBody' => '{"codigo":"000","texto":"Pago"}',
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
                                    'id' => 'pagamento-123',
                                ],
                            ],
                        ])),
                    ]),
                ),
            ),
        ),
    ],
)]
final class BoletoBatchInput extends AbstractBbPaymentInput
{
    #[Assert\Valid]
    public ?BoletoLotRequest $payload = null;
}
