<?php

namespace App\ApiResource;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\MediaType;
use ApiPlatform\OpenApi\Model\Operation as OpenApiOperation;
use ApiPlatform\OpenApi\Model\RequestBody;
use ApiPlatform\OpenApi\Model\Response;
use App\Dto\Statement\StatementResult;
use App\Dto\Transport\TlsOptions;
use App\Enum\Environment;
use App\Enum\StatementBank;
use App\State\StatementConsultProcessor;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'Extrato',
    operations: [
        new Post(
            uriTemplate: '/extratos/consultar',
            name: 'statement_consult',
            processor: StatementConsultProcessor::class,
            output: StatementResult::class,
            description: 'Consulta extrato nos provedores BB, Inter e Sicoob a partir dos fluxos mapeados no ACBrBaaS.',
            openapi: new OpenApiOperation(
                summary: 'Consultar extrato',
                description: 'Consulta extrato normalizado para BB, Inter e Sicoob.',
                responses: [
                    '200' => new Response(
                        description: 'Extrato consultado com sucesso.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(examples: new \ArrayObject([
                                'success' => [
                                    'summary' => 'Resposta de sucesso',
                                    'value' => [
                                        'success' => true,
                                        'bank' => 'bb',
                                        'environment' => 'homologacao',
                                        'statusCode' => 200,
                                        'page' => 1,
                                        'pageSize' => 1,
                                        'totalPages' => 3,
                                        'totalRecords' => 25,
                                        'balances' => [
                                            'previous' => 1200.50,
                                            'current' => 1500.75,
                                            'blocked' => 0,
                                            'limit' => 5000,
                                        ],
                                        'entries' => [[
                                            'identifier' => 'tx-123',
                                            'documentNumber' => '456789',
                                            'postingDate' => '2026-04-21',
                                            'movementDate' => '2026-04-21',
                                            'operationType' => 'C',
                                            'description' => 'TED recebida',
                                            'complementaryInfo' => 'Cliente XPTO',
                                            'amount' => 250.9,
                                            'counterpartyDocument' => '12345678901',
                                        ]],
                                        'errors' => [],
                                        'providerPayload' => [],
                                        'rawBody' => '{"numeroPaginaAtual":1}',
                                    ],
                                ],
                            ])),
                        ]),
                    ),
                    '422' => new Response(
                        description: 'Erro de validação ou regra de negócio.',
                        content: new \ArrayObject([
                            'application/json' => new MediaType(examples: new \ArrayObject([
                                'error' => [
                                    'summary' => 'Resposta de erro',
                                    'value' => [
                                        'success' => false,
                                        'bank' => 'sicoob',
                                        'environment' => 'homologacao',
                                        'statusCode' => 422,
                                        'page' => 0,
                                        'pageSize' => 0,
                                        'totalPages' => 0,
                                        'totalRecords' => 0,
                                        'balances' => null,
                                        'entries' => [],
                                        'errors' => [
                                            ['message' => 'Sicoob só permite intervalo dentro do mesmo mês.'],
                                        ],
                                        'providerPayload' => [],
                                        'rawBody' => null,
                                    ],
                                ],
                            ])),
                        ]),
                    ),
                ],
                requestBody: new RequestBody(
                    description: 'Exemplos de consulta por banco.',
                    required: true,
                    content: new \ArrayObject([
                        'application/json' => new MediaType(
                            examples: new \ArrayObject([
                                'bb' => [
                                    'summary' => 'Extrato BB',
                                    'value' => [
                                        'bank' => 'bb',
                                        'environment' => 'homologacao',
                                        'clientId' => 'seu-client-id',
                                        'clientSecret' => 'seu-client-secret',
                                        'developerApplicationKey' => 'sua-dev-app-key',
                                        'mciTestHeader' => '1234567',
                                        'agency' => '1234',
                                        'account' => '123456',
                                        'startDate' => '2026-04-01',
                                        'endDate' => '2026-04-21',
                                        'page' => 1,
                                        'pageSize' => 50,
                                    ],
                                ],
                                'inter' => [
                                    'summary' => 'Extrato Inter com mTLS',
                                    'value' => [
                                        'bank' => 'inter',
                                        'environment' => 'homologacao',
                                        'clientId' => 'seu-client-id',
                                        'clientSecret' => 'seu-client-secret',
                                        'account' => '123456',
                                        'startDate' => '2026-04-01',
                                        'endDate' => '2026-04-21',
                                        'page' => 1,
                                        'pageSize' => 100,
                                        'tls' => [
                                            'localCertPath' => 'C:/certs/inter.pem',
                                            'localPrivateKeyPath' => 'C:/certs/inter.key',
                                            'caFilePath' => 'C:/certs/ca.pem',
                                        ],
                                    ],
                                ],
                                'sicoob' => [
                                    'summary' => 'Extrato Sicoob com mTLS',
                                    'value' => [
                                        'bank' => 'sicoob',
                                        'environment' => 'homologacao',
                                        'clientId' => 'seu-client-id',
                                        'clientSecret' => 'seu-client-secret',
                                        'agency' => '1234',
                                        'account' => '123456',
                                        'startDate' => '2026-04-01',
                                        'endDate' => '2026-04-21',
                                        'tls' => [
                                            'localCertPath' => 'C:/certs/sicoob.pem',
                                            'localPrivateKeyPath' => 'C:/certs/sicoob.key',
                                            'caFilePath' => 'C:/certs/ca.pem',
                                        ],
                                    ],
                                ],
                            ]),
                        ),
                    ]),
                ),
            ),
        ),
    ],
)]
final class StatementConsultInput
{
    public StatementBank $bank = StatementBank::BANCO_DO_BRASIL;
    public Environment $environment = Environment::HOMOLOGACAO;

    #[Assert\NotBlank]
    public string $clientId = '';

    #[Assert\NotBlank]
    public string $clientSecret = '';

    public ?string $developerApplicationKey = null;
    public ?string $mciTestHeader = null;
    #[Assert\Valid]
    public ?TlsOptions $tls = null;
    public ?string $agency = null;

    #[Assert\NotBlank]
    public string $account = '';

    #[Assert\Regex('/^\d{4}-\d{2}-\d{2}$/')]
    public ?string $startDate = null;

    #[Assert\Regex('/^\d{4}-\d{2}-\d{2}$/')]
    public ?string $endDate = null;

    #[Assert\Positive]
    public ?int $page = null;

    #[Assert\Positive]
    public ?int $pageSize = null;
}
