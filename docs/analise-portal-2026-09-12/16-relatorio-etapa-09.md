# RELATÓRIO — ETAPA 09/24

## Status

CONCLUÍDA

## Escopo executado

Foi consolidado o fluxo SaaS de cadastro de empresa, aprovação, checkout,
confirmação de pagamento, ativação do tenant, criação do administrador e
assinatura. A implementação permaneceu restrita ao backend Laravel e à
documentação técnica; o `public-site/` não foi alterado.

## Alterações realizadas

- Ativação de tenant transacional e idempotente, protegida por lock da
  solicitação de cadastro.
- Repetição da confirmação do mesmo checkout retorna a empresa, o
  administrador e a assinatura existentes, sem criar duplicatas e sem
  devolver uma nova senha temporária.
- Checkout aprovado é reutilizado enquanto estiver pendente ou pago.
- Checkout expirado não pode ser confirmado.
- Pagamento SaaS é criado com chave idempotente vinculada ao checkout.
- Estados de assinatura passaram a validar transições e a impedir o retorno
  arbitrário de assinaturas canceladas/expiradas.
- Estados de pagamento passaram a validar transições e a preencher `paid_at`
  quando o pagamento é confirmado.
- Limites de usuários, clientes e chamados por período são aplicados quando o
  tenant possui assinatura SaaS ativa ou em trial. Tenants legados sem
  assinatura continuam compatíveis até sua migração para o SaaS.
- Features do plano só são liberadas para assinaturas ativas ou em trial.
- A visão global do Super Admin permanece explícita nas rotas
  `/api/superadmin/*`; administradores de tenant recebem 403.

## Arquivos alterados

- `backend/laravel/database/migrations/2026_09_15_000500_strengthen_saas_activation.php`
- `backend/laravel/app/Services/TenantActivationService.php`
- `backend/laravel/app/Services/PlanLimitService.php`
- `backend/laravel/app/Http/Controllers/Api/TenantRegistrationController.php`
- `backend/laravel/app/Http/Controllers/Api/SubscriptionController.php`
- `backend/laravel/app/Http/Controllers/Api/SaasPaymentController.php`
- `backend/laravel/app/Http/Controllers/Api/ClientController.php`
- `backend/laravel/app/Http/Controllers/Api/UserController.php`
- `backend/laravel/app/Http/Controllers/Api/SupportTicketController.php`
- `backend/laravel/app/Models/TenantRegistration.php`
- `backend/laravel/app/Models/CheckoutSession.php`
- `backend/laravel/app/Models/SaasPayment.php`
- `backend/laravel/app/Models/Subscription.php`
- `backend/laravel/tests/Feature/SaasWorkflowTest.php`

## Banco de dados

A migration `2026_09_15_000500_strengthen_saas_activation` adiciona:

- vínculos de tenant, administrador e data de ativação em
  `tenant_registrations`;
- `idempotency_key` e vínculo de pagamento em `checkout_sessions`, com índice
  único;
- vínculo ao checkout e `idempotency_key` em `saas_payments`, com índice único;
- `renewal_at` em `subscriptions`.

Nenhum dado existente foi removido.

## Testes executados

- `php artisan migrate --force` — concluído no banco local.
- `php artisan test` — 51 testes, 51 aprovados, 177 asserções.
- `php artisan test tests/Feature/SaasWorkflowTest.php` — 4 testes, 4
  aprovados, 17 asserções.
- `npm run lint:check` em `frontend/quasar` — concluído sem erros.
- `npm run build` em `frontend/quasar` — concluído; houve apenas o aviso
  existente de chunks JavaScript grandes.

## Pendências reais

- Ainda não há integração com um gateway externo nem webhook assinado; a
  confirmação disponível nesta etapa é administrativa (`mark-paid`).
- Checkout, cobrança recorrente, renovação automática e retentativas de
  pagamento ainda precisam de jobs/scheduler e integração financeira real.
- A matriz completa de permissões por recurso continua sendo expandida nas
  etapas de segurança e de módulos.

## Riscos para a próxima etapa

Relatórios de uso e cobrança recorrente devem usar a assinatura ativa mais
recente e respeitar as transições estabelecidas aqui. A integração de gateway
deve preservar as chaves idempotentes de checkout e pagamento para não criar
dupla ativação ou dupla cobrança.

## Próxima etapa recomendada

ETAPA 10/24.
