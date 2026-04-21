<?php

namespace App\Tests\State;

use ApiPlatform\Metadata\Post;
use App\ApiResource\StatementConsultInput;
use App\Baas\Statement\BancoDoBrasilStatementService;
use App\Baas\Statement\InterStatementService;
use App\Baas\Statement\SicoobStatementService;
use App\Baas\Statement\StatementService;
use App\Enum\Environment;
use App\Enum\StatementBank;
use App\State\StatementConsultProcessor;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class StatementConsultProcessorTest extends TestCase
{
    public function testProcessRejectsMissingAgencyForBancoDoBrasil(): void
    {
        $processor = new StatementConsultProcessor($this->buildService());

        $input = new StatementConsultInput();
        $input->bank = StatementBank::BANCO_DO_BRASIL;
        $input->environment = Environment::HOMOLOGACAO;
        $input->clientId = 'client';
        $input->clientSecret = 'secret';
        $input->developerApplicationKey = 'dev-key';
        $input->account = '123';

        $result = $processor->process($input, new Post(name: 'statement_consult'));

        self::assertFalse($result->success);
        self::assertSame(422, $result->statusCode);
    }

    public function testProcessDelegatesWhenInputIsValid(): void
    {
        $processor = new StatementConsultProcessor($this->buildService());

        $input = new StatementConsultInput();
        $input->bank = StatementBank::INTER;
        $input->environment = Environment::HOMOLOGACAO;
        $input->clientId = 'client';
        $input->clientSecret = 'secret';
        $input->account = '123';

        $result = $processor->process($input, new Post(name: 'statement_consult'));

        self::assertTrue($result->success);
        self::assertSame(StatementBank::INTER, $result->bank);
    }

    private function buildService(): StatementService
    {
        $bb = new BancoDoBrasilStatementService(new MockHttpClient([]), new NullLogger());

        $inter = new InterStatementService(new MockHttpClient([
            new MockResponse('{"access_token":"token","expires_in":300}', ['http_code' => 200]),
            new MockResponse('{"numeroDeElementos":0,"totalPaginas":1,"totalElementos":0,"transacoes":[]}', ['http_code' => 200]),
        ]), new NullLogger());

        $sicoob = new SicoobStatementService(new MockHttpClient([]), new NullLogger());

        return new StatementService($bb, $inter, $sicoob);
    }
}
