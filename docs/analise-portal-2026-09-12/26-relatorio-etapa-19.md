# RELATÓRIO — ETAPA 19/24

## Status

CONCLUÍDA

## Escopo realizado

Foi consolidado o núcleo de Customer Success sem misturar CS com Suporte ou Comercial. A API agora possui contas de acompanhamento por cliente, responsáveis, ações registradas, saúde manual ou automatizada, sinais operacionais, janelas de renovação e geração explícita de oportunidade de expansão.

## Saúde do cliente

O modo manual é o padrão e retorna a classificação informada pelo usuário sem inventar pontuação. O modo automatizado documenta no próprio retorno as fontes, período de atualização, pesos e fórmula. A pontuação parte de 100 e aplica descontos limitados por categoria para inadimplência, violações de SLA, tickets críticos, avaliações negativas, projetos atrasados, contratos próximos do vencimento e ausência de contato recente. Um sinal isolado não classifica o cliente como churn.

## Renovação, retenção e expansão

As janelas padrão são 90, 60 e 30 dias e podem ser substituídas pela configuração `customer_success_renewal_windows`. O painel lista contratos reais dentro dessas janelas com dias até o vencimento. Renovação cria novo ciclo com `renewed_from_id`, mantendo o contrato anterior. Churn é derivado somente quando existe contrato cancelado e não existe outro ciclo atual (ativo, em aceite ou rascunho). Uma ação de expansão cria apenas oportunidade aberta com origem `customer_success`; não registra venda.

## Alterações realizadas

- Criadas contas CS únicas por cliente e tenant.
- Criado histórico de ações CS com usuário, status, horário e metadados.
- Criado serviço de métricas com sinais reais e fórmula rastreável.
- Criado dashboard autenticado e paginado de contas CS.
- Criadas rotas para conta, ação, saúde e oportunidade de expansão.
- Adicionadas permissões `customer_success.view`, `customer_success.manage` e `customer_success.actions` para admin e Customer Success.
- Removida a alteração de contratos durante `GET /contracts`; expiração passou a ser executada por job diário.
- Customer Success passou a poder renovar contratos pela rota existente, preservando histórico.
- Dashboard Vue deixou de usar cards estáticos e consome `/customer-success/dashboard`.

## Arquivos principais

- `backend/laravel/database/migrations/2026_09_16_000007_create_customer_success_tables.php`
- `backend/laravel/database/migrations/2026_09_16_000008_add_customer_success_permissions.php`
- `backend/laravel/app/Models/CustomerSuccessAccount.php`
- `backend/laravel/app/Models/CustomerSuccessAction.php`
- `backend/laravel/app/Services/CustomerSuccessMetricsService.php`
- `backend/laravel/app/Services/ContractLifecycleService.php`
- `backend/laravel/app/Http/Controllers/Api/CustomerSuccessController.php`
- `backend/laravel/app/Jobs/ExpireContractsJob.php`
- `backend/laravel/app/Http/Controllers/Api/ContractController.php`
- `backend/laravel/routes/api.php`
- `backend/laravel/routes/console.php`
- `frontend/quasar/src/pages/customer-success/CustomerSuccessDashboard.vue`
- `frontend/quasar/src/router/routes.js`
- `backend/laravel/tests/Feature/CustomerSuccessWorkflowTest.php`

## Testes executados

- `php artisan migrate --force` — migrations 000007 e 000008 aplicadas.
- `php artisan test --filter=CustomerSuccessWorkflowTest` — 5 testes, 19 asserções, passaram.
- `php artisan test` — 81 testes, 287 asserções, passaram.
- `npm run lint` em `frontend/quasar` — passou.
- `npm run build` em `frontend/quasar` — passou; permanece apenas o aviso existente de chunks grandes.

## Pendências reais

- Não existe ainda entidade própria de solicitação de cancelamento do cliente; por isso esse sinal não é inferido artificialmente.
- Lembretes de renovação por e-mail/WhatsApp continuam dependentes das integrações de comunicação das etapas anteriores; o painel apenas apresenta a janela real.
- Integração com provedores externos de uso do produto não existe no modelo atual, portanto saúde usa somente as fontes internas listadas.

## Próxima etapa

ETAPA 20/24.
