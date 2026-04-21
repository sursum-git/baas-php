# ACBr BaaS PHP API

Conversão dos fluxos de `ACBrBaaS` para PHP com Symfony 8 e API Platform 4.

O projeto expõe:

- `POST /api/extratos/consultar`
- `POST /api/pagamentos/bb/boletos/lotes`
- `POST /api/pagamentos/bb/boletos/lotes/consultar`
- `POST /api/pagamentos/bb/boletos/pagamentos/consultar`
- `POST /api/pagamentos/bb/guias-codigo-barras/lotes`
- `POST /api/pagamentos/bb/guias-codigo-barras/lotes/consultar`
- `POST /api/pagamentos/bb/guias-codigo-barras/pagamentos/consultar`
- `POST /api/pagamentos/bb/gru`
- `POST /api/pagamentos/bb/gru/lotes/consultar`
- `POST /api/pagamentos/bb/gru/pagamentos/consultar`
- `POST /api/pagamentos/bb/darf`
- `POST /api/pagamentos/bb/darf/lotes/consultar`
- `POST /api/pagamentos/bb/darf/pagamentos/consultar`
- `POST /api/pagamentos/bb/gps`
- `POST /api/pagamentos/bb/gps/lotes/consultar`
- `POST /api/pagamentos/bb/gps/pagamentos/consultar`

## Rodando

```bash
composer install
php -S 127.0.0.1:8000 -t public
```

Swagger/OpenAPI:

- [http://127.0.0.1:8000/api/docs](http://127.0.0.1:8000/api/docs)

## Exemplo de extrato

```json
{
  "bank": "bb",
  "environment": "homologacao",
  "clientId": "seu-client-id",
  "clientSecret": "seu-client-secret",
  "developerApplicationKey": "sua-dev-app-key",
  "mciTestHeader": "1234567",
  "agency": "1234",
  "account": "123456",
  "startDate": "2026-04-01",
  "endDate": "2026-04-21",
  "page": 1,
  "pageSize": 50
}
```

`bank` aceita:

- `bb`
- `inter`
- `sicoob`

Para `inter`, `agency` pode ser omitido.

## Exemplo de pagamento BB

As operações de pagamento recebem sempre:

- `environment`
- `clientId`
- `clientSecret`
- `developerApplicationKey`
- `scopes` opcional
- `payload` tipado por lote para envio
- `id` para consulta
- `tls` opcional para mTLS (`localCertPath`, `localPrivateKeyPath`, `caFilePath`, `passphrase`)

Exemplo de envio de lote de boletos:

```json
{
  "environment": "homologacao",
  "clientId": "seu-client-id",
  "clientSecret": "seu-client-secret",
  "developerApplicationKey": "sua-dev-app-key",
  "scopes": ["pagamentos-lote.boletos-requisicao"],
  "payload": {
    "codigoContrato": 123,
    "agencia": 1234,
    "conta": 123456,
    "digitoConta": "X",
    "lancamentos": [
      {
        "numeroDocumentoDebito": 456,
        "numeroCodigoBarras": "00190500954014481606906809350314337370000000100",
        "dataPagamento": "2026-04-21",
        "valorPagamento": 10.5
      }
    ]
  },
  "tls": {
    "localCertPath": "C:/certs/client.pem",
    "localPrivateKeyPath": "C:/certs/client.key",
    "caFilePath": "C:/certs/ca.pem",
    "passphrase": "opcional"
  }
}
```

Exemplo de consulta:

```json
{
  "environment": "homologacao",
  "clientId": "seu-client-id",
  "clientSecret": "seu-client-secret",
  "developerApplicationKey": "sua-dev-app-key",
  "id": "abc123"
}
```

## Observações

- `extrato` foi normalizado para uma resposta única entre BB, Inter e Sicoob.
- `pagamentos` do BB agora usa DTOs tipados por lote para boleto, guia com código de barras, GRU, DARF e GPS.
- `mTLS` pode ser configurado por chamada via `tls.localCertPath`, `tls.localPrivateKeyPath`, `tls.caFilePath` e `tls.passphrase`.
- Os fontes Delphi usados como referência ficaram em [`/.acbr-src`](./.acbr-src).
