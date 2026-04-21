<?php

namespace App\Tests\Baas\Payments;

use App\ApiResource\Payments\BoletoBatchInput;
use App\Baas\Payments\BancoDoBrasilPaymentService;
use App\Dto\Payments\BoletoEntryRequest;
use App\Dto\Payments\BoletoLotRequest;
use App\Dto\Transport\TlsOptions;
use App\Enum\Environment;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class BancoDoBrasilPaymentServiceTest extends TestCase
{
    public function testExecuteSubmitUsesDefaultScopeAndMapsSuccess(): void
    {
        $calls = [];
        $httpClient = new MockHttpClient(function (string $method, string $url, array $options) use (&$calls) {
            $calls[] = ['method' => $method, 'url' => $url, 'options' => $options];

            if (str_contains($url, '/oauth/token')) {
                return new MockResponse('{"access_token":"pay-token"}', ['http_code' => 200]);
            }

            return new MockResponse('{"status":"criado","id":"lote-1"}', ['http_code' => 201]);
        });

        $service = new BancoDoBrasilPaymentService($httpClient, new NullLogger());

        $input = new BoletoBatchInput();
        $input->environment = Environment::HOMOLOGACAO;
        $input->clientId = 'client';
        $input->clientSecret = 'secret';
        $input->developerApplicationKey = 'dev-key';
        $payload = new BoletoLotRequest();
        $payload->codigoContrato = 123;
        $entry = new BoletoEntryRequest();
        $entry->numeroDocumentoDebito = 456;
        $entry->numeroCodigoBarras = '00190500954014481606906809350314337370000000100';
        $entry->dataPagamento = '2026-04-21';
        $entry->valorPagamento = 10.50;
        $payload->lancamentos = [$entry];
        $input->payload = $payload;

        $tls = new TlsOptions();
        $tls->localCertPath = 'C:/certs/client.pem';
        $tls->localPrivateKeyPath = 'C:/certs/client.key';
        $tls->caFilePath = 'C:/certs/ca.pem';
        $tls->passphrase = 'secret-pass';
        $input->tls = $tls;

        $result = $service->execute('bb_boleto_submit', $input);

        self::assertTrue($result->success);
        self::assertSame('lote-1', $result->data['id']);
        self::assertStringContainsString('pagamentos-lote.boletos-requisicao', json_encode($calls[0]['options'], JSON_THROW_ON_ERROR));
        self::assertStringContainsString('/lotes-boletos', $calls[1]['url']);
        self::assertSame('dev-key', $calls[1]['options']['query']['gw-dev-app-key']);
        self::assertStringContainsString('Bearer pay-token', json_encode($calls[1]['options'], JSON_THROW_ON_ERROR));
        $serializedRequest = json_encode($calls[1]['options'], JSON_THROW_ON_ERROR);
        self::assertStringContainsString('codigoContrato', $serializedRequest);
        self::assertStringContainsString('numeroCodigoBarras', $serializedRequest);
        self::assertStringContainsString('client.pem', $serializedRequest);
        self::assertStringContainsString('client.key', $serializedRequest);
        self::assertStringContainsString('ca.pem', $serializedRequest);
    }

    public function testExecuteReturnsValidationErrorWhenIdIsMissing(): void
    {
        $service = new BancoDoBrasilPaymentService(new MockHttpClient([]), new NullLogger());
        $input = new BoletoBatchInput();
        $input->environment = Environment::HOMOLOGACAO;
        $input->clientId = 'client';
        $input->clientSecret = 'secret';
        $input->developerApplicationKey = 'dev-key';

        $result = $service->execute('bb_boleto_get_lot', $input);

        self::assertFalse($result->success);
        self::assertSame(422, $result->statusCode);
    }
}
