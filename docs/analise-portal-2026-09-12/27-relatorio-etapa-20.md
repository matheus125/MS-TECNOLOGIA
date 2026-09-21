# RELATÓRIO — ETAPA 20/24

## Status

CONCLUÍDA

## Entradas públicas consolidadas

- Contato e orçamento público continuam entrando na tabela oficial de `leads`, agora com origem forçada `site`.
- Solicitação pública de suporte permanece na entidade de triagem e pode ser convertida em ticket.
- Candidatura entra em `job_applications`, com currículo validado e armazenamento local privado.
- Cadastro SaaS entra em `tenant_registrations` e não expõe o token interno na resposta pública.
- Respostas públicas não retornam models, IDs internos, tenant ou dados de workflow.

## Proteções aplicadas

- Rate limit público existente mantido em 10 requisições por minuto; webhooks usam limite separado de 30 por minuto.
- Honeypot anti-spam mantido nos formulários.
- Campos textuais públicos são removidos de HTML e espaços excedentes antes da persistência.
- Upload de currículo continua limitado a PDF/DOC/DOCX e 5 MB.
- Conversão de solicitação pública em ticket tornou-se idempotente.
- Formulário PHP legado deixou de gravar leads em arquivos. Ele encaminha o contato à API oficial e retorna indisponibilidade quando a API não está acessível.

## Webhooks e pagamentos

Foi criado `POST /api/webhooks/{provider}/payments` com:

- assinatura HMAC SHA-256 configurada por `PAYMENT_WEBHOOK_SECRET`;
- timestamp com tolerância de cinco minutos;
- ID de evento obrigatório;
- persistência em `integration_webhook_events`;
- unicidade por provedor e evento;
- resposta 202 antes do processamento assíncrono;
- job idempotente para `payment.succeeded`;
- estados `received`, `processed` e `failed`;
- registro de erro para retry operacional.

Redirect de navegador não é utilizado como confirmação. O endpoint administrativo legado `mark-paid` foi preservado para compatibilidade dos fluxos existentes e não substitui o webhook assinado em produção.

## Arquivos principais

- `backend/laravel/app/Http/Controllers/Api/PublicFormController.php`
- `backend/laravel/app/Http/Controllers/Api/TenantRegistrationController.php`
- `backend/laravel/app/Http/Controllers/Api/PublicSupportRequestController.php`
- `backend/laravel/app/Http/Controllers/Api/PaymentWebhookController.php`
- `backend/laravel/app/Jobs/ProcessPaymentWebhookJob.php`
- `backend/laravel/app/Models/IntegrationWebhookEvent.php`
- `backend/laravel/database/migrations/2026_09_16_000009_create_integration_webhook_events.php`
- `backend/laravel/routes/api.php`
- `backend/laravel/config/services.php`
- `public-site/forms/contact.php`
- `backend/laravel/tests/Feature/PublicIntegrationTest.php`

## Testes executados

- `php artisan migrate --force` — migration de eventos de integração aplicada.
- `php artisan test --filter=PublicIntegrationTest` — 4 testes, 13 asserções, passaram.
- `php artisan test` — 85 testes, 300 asserções, passaram.
- `npm run lint` — passou.
- `npm run build` — passou; permanece o aviso existente de chunks grandes.
- `php -l public-site/forms/contact.php` — passou.

## Pendências reais

- Não há provedor de pagamento externo configurado neste ambiente; o webhook está pronto, mas depende de segredo e assinatura do provedor real.
- Não foi criada uma API OAuth de terceiros; esta etapa apenas separou o canal de webhook e a autorização humana existente.
- E-mail e WhatsApp continuam sujeitos à configuração dos respectivos providers.

## Próxima etapa

ETAPA 21/24.
