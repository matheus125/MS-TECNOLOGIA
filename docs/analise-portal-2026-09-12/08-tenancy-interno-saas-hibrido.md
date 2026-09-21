# Tenancy: interno, SaaS e híbrido

## O que foi implementado

O backend agora aceita os três modos por configuração:

- `TENANCY_MODE=internal`: operação de uma empresa usando o tenant interno.
- `TENANCY_MODE=saas`: usuários comuns precisam estar vinculados a um tenant; `super_admin` permanece global.
- `TENANCY_MODE=hybrid`: tenant interno e tenants externos coexistem.

O valor padrão do `.env.example` é `hybrid`.

As rotas autenticadas passam por `IdentifyTenant` e `EnsureTenantIsActive`. O primeiro limpa o contexto a cada requisição, define o tenant do usuário e usa o primeiro tenant ativo para usuários legados sem vínculo. O segundo impede uso de empresa inativa e rejeita usuário sem tenant quando o modo é `saas`.

Modelos que possuem `tenant_id` usam `BelongsToTenant`, que aplica escopo automático de consulta quando há contexto e preenche o tenant na criação. `super_admin` não recebe escopo e continua global.

## Migração dos dados existentes

As migrations `2026_09_14_000000_consolidate_tenant_context` e `2026_09_14_000001_keep_super_admin_global` foram aplicadas ao MySQL local. Os registros sem tenant foram vinculados ao tenant ativo existente. Os 10 usuários locais ficaram no tenant 1; o `super_admin`, quando criado, permanece sem tenant.

Nenhum registro foi excluído. A migration de rollback não remove ownership para evitar órfãos.

## Validação

`TenantIsolationTest` confirmou que:

- usuário de um tenant só enxerga clientes do próprio tenant;
- `super_admin` enxerga registros de todos os tenants;
- trocar de usuário entre requisições não reutiliza o contexto do tenant anterior.

## Limites ainda existentes

O escopo automático cobre os modelos/tabelas que já possuíam `tenant_id` e, desde a migration `2026_09_14_000002`, também `leads`, `client_pipeline`, `quotes`, `recurring_services`, `support_slas`, `support_queues` e `knowledge_base_articles`. Domínios sem essa coluna ainda precisam de decisão de ownership e migrations próprias. A associação de usuários a múltiplos tenants, seleção de tenant no frontend e aplicação de limites de plano permanecem para etapas seguintes.
