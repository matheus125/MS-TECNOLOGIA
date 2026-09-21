# Arquitetura

## Estrutura atual

O projeto é dividido em três áreas:

- `public-site/`: site institucional estático/PHP simples e formulários públicos.
- `frontend/quasar/`: aplicação interna Vue 3, Quasar, PrimeVue e Vue Router.
- `backend/laravel/`: API REST Laravel, Sanctum, validações, serviços, auditoria e persistência MySQL.

O frontend chama a API por `frontend/quasar/src/services/api.js`. O backend concentra autenticação, regras, logs, LGPD, SaaS e auditoria. O banco local usa 95 tabelas, incluindo os domínios de CRM, atendimento, operação, financeiro, RH, documentos, comunicação e SaaS.

## Fluxo de uma requisição autenticada

```text
Portal Vue/Quasar
  -> serviço central de API
  -> Sanctum / usuário ativo
  -> middleware de papel (e, quando aplicado, tenant/permissão)
  -> Form Request
  -> Controller API
  -> Service/transação quando a regra é composta
  -> Model/Eloquent/MySQL
  -> auditoria/notificação/evento
```

O frontend pode esconder ações por perfil, mas isso é apenas experiência de uso. A autorização real deve continuar no backend. As rotas autenticadas agora passam pelo contexto e pela validação de tenant; os modelos que já possuem `tenant_id` aplicam escopo automático. O alias de limite de plano e os domínios que ainda não possuem `tenant_id` permanecem para consolidação nas etapas próprias.

## Direção consolidada para as próximas etapas

Controllers devem orquestrar HTTP e delegar regras compostas a serviços. Form Requests validam entrada; policies/middlewares autorizam; transações protegem operações críticas; estados importantes devem ter constantes/enums e transições explícitas; eventos/jobs ficam para entregas assíncronas; auditoria registra alterações críticas. Mudanças de banco devem ser feitas somente por migrations e manter as tabelas existentes.

Esta etapa removeu três rotas `DELETE` que eram publicadas por `apiResource`, embora seus controllers não possuíssem `destroy`. O contrato da API agora reflete as capacidades reais sem inventar operações.
