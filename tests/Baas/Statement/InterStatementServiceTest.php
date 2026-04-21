<?php

namespace App\Tests\Baas\Statement;

use App\ApiResource\StatementConsultInput;
use App\Baas\Statement\InterStatementService;
use App\Dto\Transport\TlsOptions;
use App\Enum\Environment;
use App\Enum\StatementBank;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class InterStatementServiceTest extends TestCase
{
    public function testConsultMapsSuccessfulResponse(): void
    {
        $calls = [];
        $httpClient = new MockHttpClient(function (string $method, string $url, array $options) use (&$calls) {
            $calls[] = ['method' => $method, 'url' => $url, 'options' => $options];

            if (str_contains($url, '/oauth/v2/token')) {
                return new MockResponse('{"access_token":"inter-token","expires_in":300}', ['http_code' => 200]);
            }

            return new MockResponse(json_encode([
                'numeroDeElementos' => 1,
                'totalPaginas' => 3,
                'totalElementos' => 11,
                'transacoes' => [[
                    'idTransacao' => 'tx-1',
                    'dataInclusao' => '2026-04-05 10:00:00',
                    'dataTransacao' => '2026-04-06',
                    'tipoOperacao' => 'D',
                    'tipoTransacao' => 'PIX',
                    'descricao' => 'Pix enviado',
                    'titulo' => 'Pagamento',
                    'valor' => 89.90,
                    'pix' => [
                        'cpfCnpjRecebedor' => '12345678901',
                    ],
                ]],
            ], JSON_THROW_ON_ERROR), ['http_code' => 200]);
        });

        $service = new InterStatementService($httpClient, new NullLogger());

        $input = new StatementConsultInput();
        $input->bank = StatementBank::INTER;
        $input->environment = Environment::HOMOLOGACAO;
        $input->clientId = 'client';
        $input->clientSecret = 'secret';
        $input->account = '77777';
        $input->startDate = '2026-04-01';
        $input->endDate = '2026-04-30';
        $input->page = 1;
        $input->pageSize = 100;
        $tls = new TlsOptions();
        $tls->localCertPath = 'C:/certs/inter.pem';
        $tls->localPrivateKeyPath = 'C:/certs/inter.key';
        $input->tls = $tls;

        $result = $service->consult($input);

        self::assertTrue($result->success);
        self::assertSame('tx-1', $result->entries[0]->identifier);
        self::assertSame('12345678901', $result->entries[0]->counterpartyDocument);
        $serializedOptions = json_encode($calls[1]['options'], JSON_THROW_ON_ERROR);
        self::assertStringContainsString('Bearer inter-token', $serializedOptions);
        self::assertStringContainsString('77777', $serializedOptions);
        self::assertStringContainsString('inter.pem', $serializedOptions);
        self::assertStringContainsString('inter.key', $serializedOptions);
        self::assertSame('2026-04-01', $calls[1]['options']['query']['dataInicio']);
        self::assertSame('2026-04-30', $calls[1]['options']['query']['dataFim']);
    }
}
