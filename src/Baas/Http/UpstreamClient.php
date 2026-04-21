<?php

namespace App\Baas\Http;

use App\Dto\Transport\TlsOptions;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

abstract class UpstreamClient
{
    public function __construct(
        protected readonly HttpClientInterface $httpClient,
        protected readonly LoggerInterface $logger,
    ) {
    }

    /**
     * @param array<string, mixed> $options
     * @return array{statusCode:int, body:string, json:array<int|string, mixed>}
     */
    protected function send(string $method, string $url, array $options = []): array
    {
        $this->logger->info('Upstream request', ['method' => $method, 'url' => $url]);

        try {
            $response = $this->httpClient->request($method, $url, $options);
            $body = $response->getContent(false);
        } catch (\Throwable $exception) {
            $this->logger->error('Upstream request failed', [
                'method' => $method,
                'url' => $url,
                'error' => $exception->getMessage(),
            ]);

            return [
                'statusCode' => 0,
                'body' => $exception->getMessage(),
                'json' => [['message' => $exception->getMessage()]],
            ];
        }

        return [
            'statusCode' => $this->resolveStatusCode($response),
            'body' => $body,
            'json' => $this->decodeJson($body),
        ];
    }

    /**
     * @param array<string, mixed> $form
     */
    protected function requestFormToken(
        string $url,
        array $form,
        ?array $basicAuth = null,
        array $headers = [],
        ?TlsOptions $tls = null,
    ): array {
        $options = [
            'body' => $form,
            'headers' => $headers,
        ];

        if ($basicAuth !== null) {
            $options['auth_basic'] = implode(':', $basicAuth);
        }

        $options += $this->buildTlsOptions($tls);

        return $this->send('POST', $url, $options);
    }

    private function resolveStatusCode(ResponseInterface $response): int
    {
        try {
            return $response->getStatusCode();
        } catch (\Throwable) {
            return 0;
        }
    }

    /**
     * @param array<string, mixed> $json
     * @param array<string, string> $headers
     */
    protected function requestJson(string $method, string $url, array $json = [], array $headers = []): array
    {
        return $this->send($method, $url, [
            'json' => $json,
            'headers' => $headers,
        ]);
    }

    /**
     * @param array<string, string> $headers
     * @param array<string, string|int> $query
     */
    protected function requestWithHeadersAndQuery(
        string $method,
        string $url,
        array $headers = [],
        array $query = [],
        ?TlsOptions $tls = null,
    ): array {
        return $this->send($method, $url, [
            'headers' => $headers,
            'query' => $query,
        ] + $this->buildTlsOptions($tls));
    }

    /**
     * @return array<int|string, mixed>
     */
    protected function decodeJson(?string $body): array
    {
        if ($body === null || trim($body) === '') {
            return [];
        }

        try {
            $decoded = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return [];
        }

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param array<int|string, mixed> $payload
     */
    protected function extractOauthToken(array $payload): ?string
    {
        $token = $payload['access_token'] ?? null;

        return is_string($token) && $token !== '' ? $token : null;
    }

    protected function formatDate(?string $date): ?\DateTimeImmutable
    {
        if ($date === null || $date === '') {
            return null;
        }

        $value = \DateTimeImmutable::createFromFormat('Y-m-d', $date);

        return $value ?: null;
    }

    protected function formatIsoDate(?string $date): ?string
    {
        return $this->formatDate($date)?->format('Y-m-d');
    }

    protected function normalizeDate(mixed $value, string $format = 'Y-m-d'): ?string
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format($format);
        }

        if (!is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return (new \DateTimeImmutable($value))->format($format);
        } catch (\Exception) {
            return trim($value);
        }
    }

    protected function operationTypeToCode(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $normalized = strtoupper(trim($value));

        return match ($normalized) {
            'D', 'DEBITO', 'DEBIT' => 'D',
            'C', 'CREDITO', 'CREDIT' => 'C',
            default => null,
        };
    }

    /**
     * @param list<string> $segments
     */
    protected function buildUrl(string $baseUrl, array $segments = []): string
    {
        $base = rtrim($baseUrl, '/');

        if ($segments === []) {
            return $base;
        }

        $path = implode('/', array_map(static fn (string $segment): string => rawurlencode($segment), $segments));

        return $base.'/'.$path;
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<int|string, mixed>
     */
    protected function normalizeErrors(array $payload): array
    {
        if (isset($payload['errors']) && is_array($payload['errors'])) {
            return $payload['errors'];
        }

        if (array_is_list($payload)) {
            return $payload;
        }

        return $payload === [] ? [] : [$payload];
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildTlsOptions(?TlsOptions $tls): array
    {
        if ($tls === null) {
            return [];
        }

        $options = [];

        if ($tls->localCertPath) {
            $options['local_cert'] = $tls->localCertPath;
        }

        if ($tls->localPrivateKeyPath) {
            $options['local_pk'] = $tls->localPrivateKeyPath;
        }

        if ($tls->caFilePath) {
            $options['cafile'] = $tls->caFilePath;
        }

        if ($tls->passphrase) {
            $options['passphrase'] = $tls->passphrase;
        }

        return $options;
    }

    protected function payloadToArray(mixed $payload): array
    {
        if ($payload === null) {
            return [];
        }

        if (is_array($payload)) {
            $normalized = [];
            foreach ($payload as $key => $value) {
                $normalized[$key] = $this->normalizePayloadValue($value);
            }

            return $normalized;
        }

        if (is_object($payload)) {
            return $this->payloadToArray(get_object_vars($payload));
        }

        return [];
    }

    protected function normalizePayloadValue(mixed $value): mixed
    {
        if (is_array($value)) {
            return array_map(fn (mixed $item): mixed => $this->normalizePayloadValue($item), $value);
        }

        if (is_object($value)) {
            return $this->payloadToArray($value);
        }

        return $value;
    }
}
