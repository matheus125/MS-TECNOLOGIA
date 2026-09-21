# Correções incrementais das pendências finais

## Correção aplicada

A atualização automática de faturas vencidas foi retirada do endpoint `GET /api/invoices`. O status agora é alterado exclusivamente por `InvoiceLifecycleService`, executado pelo `MarkOverdueInvoicesJob` no scheduler diário. Isso elimina efeito colateral em leitura e torna a operação observável e repetível.

## Backup local validado

Foi gerado o backup FULL local de ID 1 e executado restore em modo `isolated_dry_run`. A validação extraiu o conteúdo, encontrou o banco e confirmou integridade sem modificar o banco em uso.

## Evidências

- `php artisan test` — 90 testes, 318 asserções, passou.
- Backup FULL — status `success`, `validated_at` preenchido.
- Restore — `success: true`, modo `isolated_dry_run`, 5 arquivos extraídos.
- `php artisan ms:release-check` — migrations e backup passaram; o gate ainda está `BLOCKED` somente pelo segredo de webhook ausente.

## Pendências ainda externas

- Configuração do provider e segredo de webhook de produção.
- Homologação de segurança e fluxos com dados/usuários de ambiente de release.
- Testes concorrentes reais com MySQL e workers.
- Providers de e-mail/WhatsApp, caso façam parte do primeiro release.
