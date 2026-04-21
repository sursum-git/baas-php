<?php

namespace App\Baas\Statement;

use App\ApiResource\StatementConsultInput;
use App\Baas\Http\UpstreamClient;
use App\Dto\Statement\StatementBalance;
use App\Dto\Statement\StatementEntry;
use App\Dto\Statement\StatementResult;
use App\Enum\StatementBank;

final class BancoDoBrasilStatementService extends UpstreamClient
{
    private const AUTH_URLS = [
        'homologacao' => 'https://oauth.hm.bb.com.br/oauth/token',
        'producao' => 'https://oauth.bb.com.br/oauth/token',
    ];

    private const API_URLS = [
        'homologacao' => 'https://api.hm.bb.com.br/extratos/v1',
        'producao' => 'https://api-extratos.bb.com.br/extratos/v1',
    ];

    public function consult(StatementConsultInput $input): StatementResult
    {
        $environment = $input->environment;
        $auth = $this->requestFormToken(
            self::AUTH_URLS[$environment->value],
            [
                'grant_type' => 'client_credentials',
                'scope' => 'extrato-info',
            ],
            [$input->clientId, $input->clientSecret],
            tls: $input->tls,
        );

        $token = $this->extractOauthToken($auth['json']);
        if ($token === null) {
            return StatementResult::build(
                false,
                StatementBank::BANCO_DO_BRASIL,
                $environment,
                $auth['statusCode'],
                errors: $this->normalizeErrors($auth['json']),
                rawBody: $auth['body'],
            );
        }

        $query = [
            'gw-dev-app-key' => (string) $input->developerApplicationKey,
        ];

        if ($input->page !== null) {
            $query['numeroPaginaSolicitacao'] = $input->page;
        }

        if ($input->pageSize !== null) {
            $query['quantidadeRegistroPaginaSolicitacao'] = $input->pageSize;
        }

        if (($startDate = $this->formatBbDate($input->startDate)) !== null) {
            $query['dataInicioSolicitacao'] = $startDate;
        }

        if (($endDate = $this->formatBbDate($input->endDate)) !== null) {
            $query['dataFimSolicitacao'] = $endDate;
        }

        $headers = [
            'Authorization' => 'Bearer '.$token,
        ];

        if ($environment->value === 'homologacao' && $input->mciTestHeader) {
            $headers['x-br-com-bb-ipa-mciteste'] = $input->mciTestHeader;
        }

        $response = $this->requestWithHeadersAndQuery(
            'GET',
            $this->buildUrl(self::API_URLS[$environment->value], ['conta-corrente', 'agencia', (string) $input->agency, 'conta', $input->account]),
            $headers,
            $query,
            $input->tls,
        );

        if ($response['statusCode'] !== 200) {
            return StatementResult::build(
                false,
                StatementBank::BANCO_DO_BRASIL,
                $environment,
                $response['statusCode'],
                errors: $this->normalizeErrors($response['json']),
                providerPayload: $this->asMap($response['json']),
                rawBody: $response['body'],
            );
        }

        $payload = $this->asMap($response['json']);
        $entries = [];
        foreach (($payload['listaLancamento'] ?? []) as $item) {
            if (!is_array($item)) {
                continue;
            }

            $entry = new StatementEntry();
            $entry->documentNumber = isset($item['numeroDocumento']) ? (string) $item['numeroDocumento'] : null;
            $entry->postingDate = $this->normalizeDate($item['dataLancamento'] ?? null);
            $entry->movementDate = $this->normalizeDate($item['dataMovimento'] ?? null);
            $entry->operationType = $this->operationTypeToCode($item['indicadorSinalLancamento'] ?? null);
            $entry->description = $this->nullableString($item['textoDescricaoHistorico'] ?? null);
            $entry->complementaryInfo = $this->nullableString($item['textoInformacaoComplementar'] ?? null);
            $entry->amount = $this->nullableFloat($item['valorLancamento'] ?? null);
            $entry->counterpartyDocument = isset($item['numeroCpfCnpjContrapartida']) ? (string) $item['numeroCpfCnpjContrapartida'] : null;
            $entries[] = $entry;
        }

        return StatementResult::build(
            true,
            StatementBank::BANCO_DO_BRASIL,
            $environment,
            200,
            page: (int) ($payload['numeroPaginaAtual'] ?? 0),
            pageSize: (int) ($payload['quantidadeRegistroPaginaAtual'] ?? 0),
            totalPages: (int) ($payload['quantidadeTotalPagina'] ?? 0),
            totalRecords: (int) ($payload['quantidadeTotalRegistro'] ?? 0),
            balances: new StatementBalance(),
            entries: $entries,
            providerPayload: $payload,
            rawBody: $response['body'],
        );
    }

    private function formatBbDate(?string $date): ?string
    {
        $formatted = $this->formatDate($date)?->format('dmY');
        if ($formatted === null) {
            return null;
        }

        return ltrim($formatted, '0') ?: '0';
    }

    /**
     * @param array<int|string, mixed> $payload
     * @return array<string, mixed>
     */
    private function asMap(array $payload): array
    {
        return array_is_list($payload) ? ['items' => $payload] : $payload;
    }

    private function nullableString(mixed $value): ?string
    {
        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }

    private function nullableFloat(mixed $value): ?float
    {
        return is_numeric($value) ? (float) $value : null;
    }
}
