# RELATÓRIO — ETAPA 10/24

## Status

CONCLUÍDA

## Documentos e arquivos

- PDFs gerados pelo sistema agora usam extensão `.pdf`, MIME
  `application/pdf` e conteúdo binário PDF (`%PDF-1.4`), armazenado no disk
  privado `local`.
- Documentos enviados continuam no armazenamento privado e não dependem de
  URL pública.
- Visibilidades aceitas: `client`, `internal`, `employee`, `restricted` e
  `public`, com filtragem e autorização por perfil/cliente.
- PDFs gerados receberam `tenant_id` e download de cliente valida o vínculo
  com seu próprio cliente.

## Comunicação

- E-mail diferencia `prepared`, `sent` e `failed`. Com mailer `log` ou `array`,
  permanece `prepared`, pois esse ambiente não comprova envio nem entrega.
- WhatsApp não é marcado como enviado quando apenas preparado; o estado é
  `prepared` e a resposta informa que o provedor externo ainda não confirmou o
  envio.
- Mensagens WhatsApp aceitam `Idempotency-Key` e repetição retorna o registro
  já criado.
- Logs de comunicação receberam tenant e chaves idempotentes.

## Lembretes

- Lembretes de faturas e contratos usam chave idempotente por recurso/tipo/dia.
- O scheduler chama `ReminderService` real a cada hora.
- O serviço prepara e processa o e-mail, marcando o lembrete como `prepared`,
  `sent` ou `failed` conforme o mailer disponível.

## Automações

- O motor avalia condições antes das ações.
- Ações atualmente suportadas incluem alteração de estado e envio de e-mail.
- Logs começam como `running` e só chegam a `success` depois que todas as
  ações terminam; exceções geram `failed`.
- Execuções repetidas usam chave idempotente por regra e recurso.

## Banco de dados

Migration aplicada: `2026_09_15_000600_communication_execution_state`.

Alterações:

- `tenant_id` em documentos gerados e logs de comunicação/automação;
- `mime_type` em `generated_documents`;
- `idempotency_key` em e-mails, WhatsApp, lembretes e automações;
- `scheduled_at` em lembretes.

## Arquivos principais alterados

- `app/Services/PdfService.php`
- `app/Services/EmailService.php`
- `app/Services/WhatsappService.php`
- `app/Services/ReminderService.php`
- `app/Services/AutomationEngineService.php`
- `app/Http/Controllers/Api/DocumentController.php`
- `app/Http/Controllers/Api/PdfGenerationController.php`
- `app/Http/Controllers/Api/WhatsappMessageController.php`
- `app/Http/Requests/Document/DocumentRequest.php`
- `app/Models/GeneratedDocument.php`
- `app/Models/EmailLog.php`
- `app/Models/WhatsappMessage.php`
- `app/Models/ReminderLog.php`
- `app/Models/AutomationLog.php`
- `routes/console.php`
- `database/migrations/2026_09_15_000600_communication_execution_state.php`
- `tests/Feature/DocumentCommunicationTest.php`

## Testes executados

- `php artisan migrate --force` — concluído.
- `php artisan test` — 54 testes aprovados, 187 asserções.
- Testes específicos da etapa — PDFs reais, comunicação preparada,
  idempotência WhatsApp e automação executada.
- `npm run lint:check` — aprovado.
- `npm run build` — aprovado; permaneceu apenas o aviso de chunks grandes.

## Pendências reais

- Não existe provedor real de e-mail/WhatsApp configurado neste ambiente;
  entrega/delivery depende de credenciais e webhooks externos.
- Ações de automação ainda não cobrem todos os módulos do negócio; ações não
  suportadas são registradas como `failed`.
- Fila dedicada para cada integração externa pode ser expandida em etapa
  posterior.

## Próxima etapa

ETAPA 11/24.
