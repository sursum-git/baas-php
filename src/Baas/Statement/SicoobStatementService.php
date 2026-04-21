<?php

namespace App\Baas\Statement;

use App\ApiResource\StatementConsultInput;
use App\Baas\Http\UpstreamClient;
use App\Dto\Statement\StatementBalance;
use App\Dto\Statement\StatementEntry;
use App\Dto\Statement\StatementResult;
use App\Enum\StatementBank;

final class SicoobStatementService extends UpstreamClient
{
    private const AUTH_URLS = [
        'homologacao' => 'https://sandbox.sicoob.com.br/token',
        'producao' => 'https://auth.sicoob.com.br/auth/realms/cooperado/protocol/openid-connect/token',
    ];

    private const API_URLS = [
        'homologacao' => 'https://sandbox.sicoob.com.br/conta-corrente/v4/extrato',
        'producao' => 'https://api.sicoob.com.br/conta-corrente/v4/extrato',
    ];

    public function consult(StatementConsultInput $input): StatementResult
    {
        $environment = $input->environment;

        $auth = $this->requestFormToken(
            self::AUTH_URLS[$environment->value],
            [
                'client_id' => $input->clientId,
                'grant_type' => 'client_credentials',
                'scope' => 'cco_transferencias cco_consulta openid',
            ],
            [$input->clientId, $input->clientSecret],
            tls: $input->tls,
        );

        $token = $this->extractOauthToken($auth['json']);
        if ($token === null) {
            return StatementResult::build(
                false,
                StatementBank::SICOOB,
                $environment,
                $auth['statusCode'],
                errors: $this->normalizeErrors($auth['json']),
                rawBody: $auth['body'],
            );
        }

        $startDate = $this->formatDate($input->startDate);
        $endDate = $this->formatDate($input->endDate);

        if ($startDate !== null && $endDate !== null && $startDate->format('Ym') !== $endDate->format('Ym')) {
            return StatementResult::build(
                false,
                StatementBank::SICOOB,
                $environment,
                422,
                errors: [['message' => 'Sicoob só permite intervalo dentro do mesmo mês.']],
            );
        }

        $referenceDate = $startDate ?? $endDate ?? new \DateTimeImmutable();
        $url = $this->buildUrl(
            self::API_URLS[$environment->value],
            [$referenceDate->format('n'), $referenceDate->format('Y')],
        );

        $response = $this->requestWithHeadersAndQuery(
            'GET',
            $url,
            [
                'Authorization' => 'Bearer '.$token,
                'client_id' => $input->clientId,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            [
                'agruparCNAB' => 'false',
                'numeroContaCorrente' => $input->account,
            ],
            $input->tls,
        );

        if ($response['statusCode'] !== 200) {
            return StatementResult::build(
                false,
                StatementBank::SICOOB,
                $environment,
                $response['statusCode'],
                errors: $this->normalizeErrors($response['json']),
                providerPayload: $this->asMap($response['json']),
                rawBody: $response['body'],
            );
        }

        $payload = $this->asMap($response['json']);
        $entries = [];
        foreach (($payload['transacoes'] ?? []) as $item) {
            if (!is_array($item)) {
                continue;
            }

            $entry = new StatementEntry();
            $entry->identifier = $this->nullableString($item['transactionId'] ?? null);
            $entry->postingDate = $this->normalizeDate($item['dataLote'] ?? null);
            $entry->movementDate = $this->normalizeDate($item['data'] ?? null);
            $entry->operationType = $this->operationTypeToCode($item['tipo'] ?? null);
            $entry->description = $this->nullableString($item['descricao'] ?? null);
            $entry->documentNumber = $this->nullableString($item['numeroDocumento'] ?? null);
            $entry->counterpartyDocument = $this->nullableString($item['cpfCnpj'] ?? null);
            $entry->complementaryInfo = $this->nullableString($item['descInfComplementar'] ?? null);
            $entry->amount = $this->nullableFloat($item['valor'] ?? null);
            $entries[] = $entry;
        }

        $balances = new StatementBalance();
        $balances->current = $this->nullableFloat($payload['saldoAtual'] ?? null);
        $balances->blocked = $this->nullableFloat($payload['saldoBloqueado'] ?? null);
        $balances->limit = $this->nullableFloat($payload['saldoLimite'] ?? null);
        $balances->previous = $this->nullableFloat($payload['saldoAnterior'] ?? null);

        return StatementResult::build(
            true,
            StatementBank::SICOOB,
            $environment,
            200,
            page: 1,
            pageSize: count($entries),
            totalPages: 1,
            totalRecords: count($entries),
            balances: $balances,
            entries: $entries,
            providerPayload: $payload,
            rawBody: $response['body'],
        );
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
