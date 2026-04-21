# Postman

Este projeto já inclui collections e environment prontos para teste da API.

## Arquivos

- `postman/acbr-baas-php.postman_collection.json`
  Collection gerada diretamente do OpenAPI. Boa para inspeção completa da API.
- `postman/acbr-baas-php.by-bank.postman_collection.json`
  Collection reorganizada por banco: `Banco do Brasil`, `Inter` e `Sicoob`.
- `postman/acbr-baas-php.happy-path.postman_collection.json`
  Collection mais leve, focada em uso operacional.
- `postman/acbr-baas-php.local.postman_environment.json`
  Environment local com variáveis já mapeadas nos bodies.

## Recomendação

Para uso diário, importe:

- `postman/acbr-baas-php.happy-path.postman_collection.json`
- `postman/acbr-baas-php.local.postman_environment.json`

Se quiser navegar pela API inteira ou comparar exemplos do OpenAPI, use:

- `postman/acbr-baas-php.postman_collection.json`

Se quiser separar por banco, use:

- `postman/acbr-baas-php.by-bank.postman_collection.json`

## Como importar

1. Abra o Postman.
2. Clique em `Import`.
3. Selecione uma collection da pasta `postman/`.
4. Importe também `postman/acbr-baas-php.local.postman_environment.json`.
5. Ative o environment `ACBr BaaS PHP API Local`.

## Variáveis principais

Preencha antes de testar:

- `baseUrl`
- `clientId`
- `clientSecret`
- `developerApplicationKey`

Variáveis comuns de apoio:

- `environment`
- `bank`
- `agency`
- `account`
- `startDate`
- `endDate`
- `requestId`

Variáveis de pagamento BB:

- `codigoContrato`
- `digitoConta`
- `numeroDocumentoDebito`
- `paymentAmount`
- `boletoBarcode`
- `guiaBarcode`
- `referenceNumber`
- `codigoReceitaTributo`
- `codigoIdentificadorTributo`
- `codigoReceitaGps`
- `competenciaGps`
- `identificacaoContribuinte`

Variáveis de mTLS:

- `localCertPath`
- `localPrivateKeyPath`
- `caFilePath`
- `passphrase`

## Fluxo rápido

Suba a API localmente:

```bash
composer install
php -S 127.0.0.1:8000 -t public
```

Depois, no Postman:

1. Configure `baseUrl` como `http://127.0.0.1:8000`.
2. Preencha credenciais do banco no environment.
3. Rode primeiro uma request de `Extrato`.
4. Para consultas de pagamento, copie o `id` retornado e grave em `requestId`.

## Bancos

`Banco do Brasil`

- Extrato
- Pagamentos de boletos
- Pagamentos de guias com código de barras
- GRU
- DARF
- GPS

`Inter`

- Extrato
- Pode exigir mTLS, conforme seu contrato e ambiente

`Sicoob`

- Extrato
- Pode exigir mTLS, conforme seu contrato e ambiente

## Observações

- Os bodies das requests já usam variáveis do environment.
- A collection `happy-path` foi reduzida para ficar mais leve no Postman.
- A collection `by-bank` já separa os endpoints por banco e deixa o uso mais direto.
- Se `Inter` ou `Sicoob` exigirem certificado cliente, ajuste `localCertPath`, `localPrivateKeyPath`, `caFilePath` e `passphrase`.
