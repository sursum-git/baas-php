<?php

namespace App\Tests\Baas\Statement;

use App\ApiResource\StatementConsultInput;
use App\Baas\Statement\SicoobStatementService;
use App\Dto\Transport\TlsOptions;
use App\Enum\Environment;
use App\Enum\StatementBank;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class SicoobStatementServiceTest extends TestCase
{
    public function testConsultRejectsDateRangeAcrossDifferentMonths(): void
    {
        $httpClient = new MockHttpClient([
            new MockResponse('{"access_token":"sicoob-token","expires_in":300}', ['http_code' => 200]),
        ]);
        $service = new SicoobStatementService($httpClient, new NullLogger());

        $input = new StatementConsultInput();
        $input->bank = StatementBank::SICOOB;
        $input->environment = Environment::HOMOLOGACAO;
        $input->clientId = 'client';
        $input->clientSecret = 'secret';
        $input->agency = '1234';
        $input->account = '88888';
        $input->startDate = '2026-04-30';
        $input->endDate = '2026-05-01';

        $result = $service->consult($input);

        self::assertFalse($result->success);
        self::assertSame(422, $result->statusCode);
        self::assertSame('Sicoob só permite intervalo dentro do mesmo mês.', $result->errors[0]['message']);
    }

    public function testConsultMapsSuccessfulResponse(): void
    {
        $calls = [];
        $httpClient = new MockHttpClient(function (string $method, string $url, array $options) use (&$calls) {
            $calls[] = ['method' => $method, 'url' => $url, 'options' => $options];

            if (str_contains($url, '/token')) {
                return new MockResponse('{"access_token":"sicoob-token","expires_in":300}', ['http_code' => 200]);
            }

            return new MockResponse(json_encode([
                'saldoAtual' => 100.50,
                'saldoBloqueado' => 10.25,
                'saldoLimite' => 200.00,
                'saldoAnterior' => 80.00,
                'transacoes' => [[
                    'transactionId' => 's-1',
                    'tipo' => 'CREDITO',
                    'valor' => 20.50,
                    'data' => '2026-04-07',
                    'dataLote' => '2026-04-06',
                    'descricao' => 'Recebimento',
                    'numeroDocumento' => '999',
                    'cpfCnpj' => '11222333000144',
                    'descInfComplementar' => 'Pagamento teste',
                ]],
            ], JSON_THROW_ON_ERROR), ['http_code' => 200]);
        });

        $service = new SicoobStatementService($httpClient, new NullLogger());

        $input = new StatementConsultInput();
        $input->bank = StatementBank::SICOOB;
        $input->environment = Environment::HOMOLOGACAO;
        $input->clientId = 'client';
        $input->clientSecret = 'secret';
        $input->agency = '1234';
        $input->account = '88888';
        $input->startDate = '2026-04-01';
        $input->endDate = '2026-04-20';
        $tls = new TlsOptions();
        $tls->localCertPath = 'C:/certs/sicoob.pem';
        $input->tls = $tls;

        $result = $service->consult($input);

        self::assertTrue($result->success);
        self::assertSame(100.50, $result->balances?->current);
        self::assertSame('s-1', $result->entries[0]->identifier);
        self::assertSame('C', $result->entries[0]->operationType);
        self::assertStringContainsString('/extrato/4/2026', $calls[1]['url']);
        self::assertSame('88888', $calls[1]['options']['query']['numeroContaCorrente']);
        $serializedOptions = json_encode($calls[1]['options'], JSON_THROW_ON_ERROR);
        self::assertStringContainsString('client', $serializedOptions);
        self::assertStringContainsString('sicoob.pem', $serializedOptions);
    }
}
