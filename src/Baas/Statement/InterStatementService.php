<?php

namespace App\Baas\Statement;

use App\ApiResource\StatementConsultInput;
use App\Baas\Http\UpstreamClient;
use App\Dto\Statement\StatementBalance;
use App\Dto\Statement\StatementEntry;
use App\Dto\Statement\StatementResult;
use App\Enum\StatementBank;

final class InterStatementService extends UpstreamClient
{
    private const BASE_URLS = [
        'homologacao' => 'https://cdpj-sandbox.partners.uatinter.co',
        'producao' => 'https://cdpj.partners.bancointer.com.br',
    ];

    public function consult(StatementConsultInput $input): StatementResult
    {
        $environment = $input->environment;
        $baseUrl = self::BASE_URLS[$environment->value];

        $auth = $this->requestFormToken(
            $baseUrl.'/oauth/v2/token',
            [
                'grant_type' => 'client_credentials',
                'scope' => 'extrato.read',
                'client_id' => $input->clientId,
                'client_secret' => $input->clientSecret,
            ],
            tls: $input->tls,
        );

        $token = $this->extractOauthToken($auth['json']);
        if ($token === null) {
            return StatementResult::build(
                false,
                StatementBank::INTER,
                $environment,
                $auth['statusCode'],
                errors: $this->normalizeErrors($auth['json']),
                rawBody: $auth['body'],
            );
        }

        $query = [];
        if ($input->page !== null) {
            $query['pagina'] = $input->page;
        }

        if ($input->pageSize !== null) {
            $query['tamanhoPagina'] = $input->pageSize;
        }

        if (($startDate = $this->formatIsoDate($input->startDate)) !== null) {
            $query['dataInicio'] = $startDate;
        }

        if (($endDate = $this->formatIsoDate($input->endDate)) !== null) {
            $query['dataFim'] = $endDate;
        }

        $response = $this->requestWithHeadersAndQuery(
            'GET',
            $baseUrl.'/banking/v2/extrato/completo',
            [
                'Authorization' => 'Bearer '.$token,
                'x-conta-corrente' => $input->account,
            ],
            $query,
            $input->tls,
        );

        if ($response['statusCode'] !== 200) {
            return StatementResult::build(
                false,
                StatementBank::INTER,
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
            $entry->identifier = $this->nullableString($item['idTransacao'] ?? null);
            $entry->postingDate = $this->normalizeDate($item['dataInclusao'] ?? null);
            $entry->movementDate = $this->normalizeDate($item['dataTransacao'] ?? null);
            $entry->operationType = $this->operationTypeToCode($item['tipoOperacao'] ?? null);
            $entry->description = $this->nullableString($item['descricao'] ?? null);
            $entry->complementaryInfo = $this->nullableString($item['titulo'] ?? null);
            $entry->amount = $this->nullableFloat($item['valor'] ?? null);
            $entry->counterpartyDocument = $this->extractInterCounterpartyDocument($item, $entry->operationType);
            $entries[] = $entry;
        }

        return StatementResult::build(
            true,
            StatementBank::INTER,
            $environment,
            200,
            page: $input->page ?? 0,
            pageSize: (int) ($payload['numeroDeElementos'] ?? 0),
            totalPages: (int) ($payload['totalPaginas'] ?? 0),
            totalRecords: (int) ($payload['totalElementos'] ?? 0),
            balances: new StatementBalance(),
            entries: $entries,
            providerPayload: $payload,
            rawBody: $response['body'],
        );
    }

    /**
     * @param array<string, mixed> $item
     */
    private function extractInterCounterpartyDocument(array $item, ?string $operationType): ?string
    {
        $kind = strtoupper((string) ($item['tipoTransacao'] ?? ''));

        return match ($kind) {
            'BOLETOCOBRANCA' => $this->nestedString($item, ['boletoCobranca', 'cpfCnpj']),
            'PAGAMENTO' => $this->nestedString($item, ['pagamento', 'cpfCnpj']),
            'PIX' => $operationType === 'D'
                ? $this->nestedString($item, ['pix', 'cpfCnpjRecebedor'])
                : $this->nestedString($item, ['pix', 'cpfCnpjPagador']),
            'TRANSFERENCIA' => $operationType === 'D'
                ? $this->nestedString($item, ['transferencia', 'cpfCnpjRecebedor'])
                : $this->nestedString($item, ['transferencia', 'cpfCnpjPagador']),
            default => null,
        };
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    private function asMap(array $payload): array
    {
        return array_is_list($payload) ? ['items' => $payload] : $payload;
    }

    /**
     * @param array<string, mixed> $payload
     * @param list<string> $path
     */
    private function nestedString(array $payload, array $path): ?string
    {
        $value = $payload;
        foreach ($path as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return null;
            }

            $value = $value[$segment];
        }

        return is_string($value) && trim($value) !== '' ? trim($value) : null;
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
