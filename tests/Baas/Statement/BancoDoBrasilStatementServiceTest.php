<?php

namespace App\Tests\Baas\Statement;

use App\ApiResource\StatementConsultInput;
use App\Baas\Statement\BancoDoBrasilStatementService;
use App\Enum\Environment;
use App\Enum\StatementBank;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class BancoDoBrasilStatementServiceTest extends TestCase
{
    public function testConsultMapsSuccessfulResponse(): void
    {
        $calls = [];
        $httpClient = new MockHttpClient(function (string $method, string $url, array $options) use (&$calls) {
            $calls[] = ['method' => $method, 'url' => $url, 'options' => $options];

            if (str_contains($url, '/oauth/token')) {
                return new MockResponse('{"access_token":"bb-token","expires_in":300}', ['http_code' => 200]);
            }

            return new MockResponse(json_encode([
                'numeroPaginaAtual' => 2,
                'quantidadeRegistroPaginaAtual' => 1,
                'quantidadeTotalPagina' => 4,
                'quantidadeTotalRegistro' => 25,
                'listaLancamento' => [[
                    'numeroDocumento' => 12345,
                    'dataLancamento' => '2026-04-05',
                    'dataMovimento' => '2026-04-06',
                    'indicadorSinalLancamento' => 'C',
                    'textoDescricaoHistorico' => 'TED recebida',
                    'textoInformacaoComplementar' => 'Cliente XPTO',
                    'valorLancamento' => 150.35,
                    'numeroCpfCnpjContrapartida' => 12345678901,
                ]],
            ], JSON_THROW_ON_ERROR), ['http_code' => 200]);
        });

        $service = new BancoDoBrasilStatementService($httpClient, new NullLogger());

        $input = new StatementConsultInput();
        $input->bank = StatementBank::BANCO_DO_BRASIL;
        $input->environment = Environment::HOMOLOGACAO;
        $input->clientId = 'client';
        $input->clientSecret = 'secret';
        $input->developerApplicationKey = 'dev-key';
        $input->mciTestHeader = 'mci-123';
        $input->agency = '1234';
        $input->account = '99999';
        $input->startDate = '2026-04-01';
        $input->endDate = '2026-04-21';
        $input->page = 2;
        $input->pageSize = 50;

        $result = $service->consult($input);

        self::assertTrue($result->success);
        self::assertSame(2, $result->page);
        self::assertSame(1, count($result->entries));
        self::assertSame('TED recebida', $result->entries[0]->description);
        self::assertSame('C', $result->entries[0]->operationType);
        self::assertCount(2, $calls);
        self::assertSame('POST', $calls[0]['method']);
        self::assertSame('GET', $calls[1]['method']);
        self::assertStringContainsString('/conta-corrente/agencia/1234/conta/99999', $calls[1]['url']);
        self::assertSame('dev-key', $calls[1]['options']['query']['gw-dev-app-key']);
        self::assertSame(2, $calls[1]['options']['query']['numeroPaginaSolicitacao']);
        self::assertSame(50, $calls[1]['options']['query']['quantidadeRegistroPaginaSolicitacao']);
        self::assertSame('1042026', $calls[1]['options']['query']['dataInicioSolicitacao']);
        self::assertSame('21042026', $calls[1]['options']['query']['dataFimSolicitacao']);
        $serializedOptions = json_encode($calls[1]['options'], JSON_THROW_ON_ERROR);
        self::assertStringContainsString('Bearer bb-token', $serializedOptions);
        self::assertStringContainsString('mci-123', $serializedOptions);
    }
}
