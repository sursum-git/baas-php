<?php

namespace App\Baas\Payments;

use App\ApiResource\Payments\AbstractBbPaymentInput;
use App\Baas\Http\UpstreamClient;
use App\Dto\GatewayResult;

final class BancoDoBrasilPaymentService extends UpstreamClient
{
    private const AUTH_URLS = [
        'homologacao' => 'https://oauth.hm.bb.com.br/oauth/token',
        'producao' => 'https://oauth.bb.com.br/oauth/token',
    ];

    private const API_URLS = [
        'homologacao' => 'https://api.hm.bb.com.br/pagamentos-lote/v1',
        'producao' => 'https://api-ip.bb.com.br/pagamentos-lote/v1',
    ];

    /**
     * @var array<string, array{method:string, path:list<string>, success:int, defaultScopes:list<string>, requiresId:bool, requiresPayload:bool}>
     */
    private const OPERATIONS = [
        'bb_boleto_submit' => ['method' => 'POST', 'path' => ['lotes-boletos'], 'success' => 201, 'defaultScopes' => ['pagamentos-lote.boletos-requisicao'], 'requiresId' => false, 'requiresPayload' => true],
        'bb_boleto_get_lot' => ['method' => 'GET', 'path' => ['lotes-boletos', '{id}', 'solicitacao'], 'success' => 200, 'defaultScopes' => ['pagamentos-lote.boletos-info'], 'requiresId' => true, 'requiresPayload' => false],
        'bb_boleto_get_payment' => ['method' => 'GET', 'path' => ['boletos', '{id}'], 'success' => 200, 'defaultScopes' => ['pagamentos-lote.pagamentos-info'], 'requiresId' => true, 'requiresPayload' => false],
        'bb_guia_submit' => ['method' => 'POST', 'path' => ['lotes-guias-codigo-barras'], 'success' => 201, 'defaultScopes' => ['pagamentos-lote.guias-codigo-barras-requisicao'], 'requiresId' => false, 'requiresPayload' => true],
        'bb_guia_get_lot' => ['method' => 'GET', 'path' => ['lotes-guias-codigo-barras', '{id}', 'solicitacao'], 'success' => 200, 'defaultScopes' => ['pagamentos-lote.guias-codigo-barras-info'], 'requiresId' => true, 'requiresPayload' => false],
        'bb_guia_get_payment' => ['method' => 'GET', 'path' => ['guias-codigo-barras', '{id}'], 'success' => 200, 'defaultScopes' => ['pagamentos-lote.pagamentos-codigo-barras-info'], 'requiresId' => true, 'requiresPayload' => false],
        'bb_gru_submit' => ['method' => 'POST', 'path' => ['pagamentos-gru'], 'success' => 201, 'defaultScopes' => ['pagamentos-lote.guias-sem-codigo-barras-requisicao'], 'requiresId' => false, 'requiresPayload' => true],
        'bb_gru_get_lot' => ['method' => 'GET', 'path' => ['lotes-gru', '{id}', 'solicitacao'], 'success' => 200, 'defaultScopes' => ['pagamentos-lote.guias-sem-codigo-barras-info'], 'requiresId' => true, 'requiresPayload' => false],
        'bb_gru_get_payment' => ['method' => 'GET', 'path' => ['gru', '{id}'], 'success' => 200, 'defaultScopes' => ['pagamentos-lote.pagamentos-info'], 'requiresId' => true, 'requiresPayload' => false],
        'bb_darf_submit' => ['method' => 'POST', 'path' => ['lotes-darf-normal-preto'], 'success' => 201, 'defaultScopes' => ['pagamentos-lote.guias-sem-codigo-barras-requisicao'], 'requiresId' => false, 'requiresPayload' => true],
        'bb_darf_get_lot' => ['method' => 'GET', 'path' => ['lotes-darf-preto-normal', '{id}', 'solicitacao'], 'success' => 200, 'defaultScopes' => ['pagamentos-lote.guias-sem-codigo-barras-info'], 'requiresId' => true, 'requiresPayload' => false],
        'bb_darf_get_payment' => ['method' => 'GET', 'path' => ['darf-preto', '{id}'], 'success' => 200, 'defaultScopes' => ['pagamentos-lote.pagamentos-info'], 'requiresId' => true, 'requiresPayload' => false],
        'bb_gps_submit' => ['method' => 'POST', 'path' => ['lotes-gps'], 'success' => 201, 'defaultScopes' => ['pagamentos-lote.guias-sem-codigo-barras-requisicao'], 'requiresId' => false, 'requiresPayload' => true],
        'bb_gps_get_lot' => ['method' => 'GET', 'path' => ['lotes-gps', '{id}', 'solicitacao'], 'success' => 200, 'defaultScopes' => ['pagamentos-lote.guias-sem-codigo-barras-info'], 'requiresId' => true, 'requiresPayload' => false],
        'bb_gps_get_payment' => ['method' => 'GET', 'path' => ['gps', '{id}'], 'success' => 200, 'defaultScopes' => ['pagamentos-lote.pagamentos-info'], 'requiresId' => true, 'requiresPayload' => false],
    ];

    public function execute(string $operation, AbstractBbPaymentInput $input): GatewayResult
    {
        $config = self::OPERATIONS[$operation] ?? null;
        if ($config === null) {
            return GatewayResult::build(false, 'bb', $operation, $input->environment, 400, errors: [['message' => 'Operação BB não mapeada.']]);
        }

        if ($config['requiresId'] && ($input->id === null || trim($input->id) === '')) {
            return GatewayResult::build(false, 'bb', $operation, $input->environment, 422, errors: [['message' => 'O campo id é obrigatório para esta operação.']]);
        }

        $payload = property_exists($input, 'payload') ? $input->payload : null;

        if ($config['requiresPayload'] && $payload === null) {
            return GatewayResult::build(false, 'bb', $operation, $input->environment, 422, errors: [['message' => 'O campo payload é obrigatório para esta operação.']]);
        }

        $scopes = $input->scopes !== [] ? $input->scopes : $config['defaultScopes'];

        $auth = $this->requestFormToken(
            self::AUTH_URLS[$input->environment->value],
            [
                'grant_type' => 'client_credentials',
                'scope' => implode(' ', $scopes),
            ],
            [$input->clientId, $input->clientSecret],
            tls: $input->tls,
        );

        $token = $this->extractOauthToken($auth['json']);
        if ($token === null) {
            return GatewayResult::build(
                false,
                'bb',
                $operation,
                $input->environment,
                $auth['statusCode'],
                errors: $this->normalizeErrors($auth['json']),
                rawBody: $auth['body'],
            );
        }

        $path = array_map(
            fn (string $segment): string => $segment === '{id}' ? (string) $input->id : $segment,
            $config['path'],
        );

        $url = $this->buildUrl(self::API_URLS[$input->environment->value], $path);
        $headers = [
            'Authorization' => 'Bearer '.$token,
        ];

        $options = [
            'headers' => $headers,
            'query' => [
                'gw-dev-app-key' => $input->developerApplicationKey,
            ],
        ];

        if ($config['method'] === 'POST') {
            $options['json'] = $this->payloadToArray($payload);
        }

        $options += $this->buildTlsOptions($input->tls);

        $response = $this->send($config['method'], $url, $options);
        $success = $response['statusCode'] === $config['success'];

        return GatewayResult::build(
            $success,
            'bb',
            $operation,
            $input->environment,
            $response['statusCode'],
            data: $success ? $this->asMap($response['json']) : [],
            errors: $success ? [] : $this->normalizeErrors($response['json']),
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
}
