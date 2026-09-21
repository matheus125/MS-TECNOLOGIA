# Arquitetura final integrada — MS Tecnologia

## Limites e fluxo técnico

O sistema mantém três superfícies: `public-site/` (institucional e entradas públicas), `frontend/quasar/` (portal autenticado) e `backend/laravel/` (API e regras). O fluxo autenticado é:

```text
Vue/Quasar → serviço central de API → Sanctum → tenant/maintenance
→ permissão/policy → Form Request → Controller → Service/transação
→ Model/Eloquent/MySQL → evento/job/auditoria
```

Controllers permanecem responsáveis por HTTP e composição da resposta. Validação fica em Form Requests, autorização em middleware/policies/escopo de tenant e regras compostas em Services. Jobs são usados para processamento externo ou temporal. A persistência continua em Eloquent e migrations.

## Fontes oficiais e dependências

| Módulo | Fonte oficial | Service/regra | API | Perfis | Dependências |
|---|---|---|---|---|---|
| Cliente | `clients` / `Client` | `ClientService` e políticas | `/api/clients` | admin, comercial, CS, suporte, financeiro, cliente (próprio) | usuário, tenant |
| Comercial | `leads`, `client_pipeline`, `quotes`, `proposals` | conversão, transições e aprovação | `/api/leads`, `/api/pipeline`, `/api/quotes`, `/api/proposals` | admin, comercial, CS | cliente |
| Contratos | `contracts` + histórico/versões | `ContractLifecycleService`, `ExpireContractsJob` | `/api/contracts` | admin, comercial, CS, cliente (próprio) | cliente, proposta |
| Projetos/serviços | `service_projects`, `recurring_services` | serviços de projeto e recorrência | `/api/service-projects`, `/api/recurring-services` | admin, comercial, suporte, CS, cliente (próprio) | contrato, cliente |
| Suporte/SLA | `support_tickets`, mensagens, filas e SLA | `SupportSlaService`, `RefreshSupportSlaJob` | `/api/support-tickets`, `/api/support-queues` | suporte, admin, cliente (próprio) | cliente, contrato, OS |
| Ordens de serviço | `service_orders` | transições, aceite e execução | `/api/service-orders` | suporte, admin, funcionário, cliente (próprio) | ticket, projeto, equipamento, estoque |
| Equipamentos/estoque | `client_equipments`, `stock_movements` | `StockBalanceService` | `/api/client-equipments`, `/api/stock-*` | suporte, admin, funcionário, cliente (próprio) | cliente, OS |
| Financeiro | `invoices`, `payments`, `expenses` | `PaymentService`, faturamento e conciliação | `/api/invoices`, `/api/payments`, `/api/expenses` | financeiro, admin, cliente (próprio) | cliente, contrato/OS |
| Documentos | `documents`, templates e arquivos no disk privado | `DocumentService`, geração PDF/job | `/api/documents` | conforme visibilidade e perfil | cliente, contrato, tenant |
| Agenda | `appointments` | disponibilidade, remarcação e cancelamento | `/api/appointments` | admin, suporte, funcionário, cliente (próprio) | funcionário, ticket/OS/projeto |
| Customer Success | `customer_success_accounts` e métricas derivadas | `CustomerSuccessMetricsService` | `/api/customer-success` | CS, admin, cliente (visão autorizada) | cliente, contrato, suporte, financeiro |
| RH | `employees`, ponto, férias e folha | serviços de RH e escopo do funcionário | `/api/employees`, `/api/vacations`, `/api/time-entries` | rh, admin, funcionário (próprio) | usuário, tenant |
| Privacidade/compliance | requests, consentimentos, eventos e auditoria | serviços LGPD | `/api/privacy-*`, `/api/audit-logs` | compliance, admin, titular (próprio) | usuário, tenant |
| SaaS | `tenants`, planos, assinaturas e webhooks | `TenantActivationService`, jobs de webhook | `/api/tenants`, `/api/subscriptions`, `/api/webhooks` | super_admin, admin do tenant | pagamento, tenant |

Estados financeiros, contratuais, de suporte, OS e estoque continuam nas tabelas de origem e em seus históricos. Customer Success, dashboards e relatórios consultam essas fontes; não mantêm cópias concorrentes de status.

## Tenant, autorização e auditoria

`BelongsToTenant` aplica escopo global aos modelos tenant-aware e preenche `tenant_id` na criação. Rotas autenticadas passam por Sanctum e middlewares de tenant/permissão; escopos de proprietário limitam cliente e funcionário. Super Admin tem acesso global somente por rotas explicitamente autorizadas. Notas internas e arquivos restritos são filtrados no backend.

Foi consolidado um identificador de requisição em `RequestId`: aceita `X-Request-Id` validado ou gera UUID, grava contexto no logger e devolve o mesmo cabeçalho. Auditorias críticas agora persistem esse valor em `audit_logs.request_id`, permitindo correlacionar resposta, logs e mudanças de estado.

## Observabilidade e operação

`/api/system/health` verifica banco, cache, storage, fila, mail e versão. Falhas de jobs ficam em `failed_jobs`; integrações usam logs próprios e estados de entrega. O gate `php artisan ms:release-check` permanece como validação antes de produção. Na execução desta etapa, migrations passaram; o gate continua bloqueado por segredo de webhook ausente e backup validado não evidenciado.

## Performance observada

Endpoints de domínio usam paginação backend, em geral com 20 itens por página, e índices tenant/estado/data já existentes. Dashboards e relatórios limitam listas de resumo. Foram identificados como P2 para profiling e otimização baseada em métricas: métricas de Customer Success que consultam contratos por conta, agregações de DashboardMetricsService que materializam coleções para médias e alguns relatórios operacionais que carregam conjuntos em memória. Não há alteração estrutural nesta etapa sem evidência de volume.

## Testabilidade

Backend: 89 testes e 314 asserções passaram após a migration de correlação. Frontend: lint e build passaram; o build mantém apenas o aviso conhecido de chunks grandes. Não há executor E2E configurado no repositório para esta etapa. Concorrência real em MySQL/filas, restauração de backup e homologação humana continuam gates operacionais da etapa 22.
