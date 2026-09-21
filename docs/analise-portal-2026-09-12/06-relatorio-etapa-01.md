# RELATÓRIO — ETAPA 01/24

Execução concluída em 14/09/2026. Os artefatos de inventário permanecem na pasta de análise criada em 12/09/2026.

## Status
CONCLUÍDA

## Análise inicial

O projeto já tinha a separação `public-site`, `frontend/quasar` e `backend/laravel`, API REST com Sanctum, 17 migrations aplicadas, MySQL local, 319 entradas de rota API, 85 controllers API, 86 models, Form Requests, services, middlewares, auditoria, testes e scheduler. O frontend tinha Vue 3/Quasar/PrimeVue, Vue Router, serviço central de API, rotas protegidas por perfil, layouts compartilhados e páginas para os domínios previstos.

A fotografia do banco local tinha 95 tabelas, 970 colunas, 148 FKs e dados em 49 tabelas. A base técnica já cobria autenticação, clientes, CRM, atendimento, financeiro, RH, documentos, comunicação, privacidade e estruturas SaaS, porém em níveis diferentes de completude.

Foram identificados riscos que não pertencem a esta etapa de implementação: isolamento de tenant ainda não uniforme, permissões granulares sem aplicação geral, conflitos entre papéis de rota/controller, escopos de proprietário incompletos, arquivos públicos, paginação do componente genérico limitada à página carregada e vários serviços ainda iniciais.

## Alterações realizadas

- Removidas as ações `destroy` dos `apiResource` de `knowledge-base-articles`, `proposals` e `client-pipeline`, pois os três controllers não possuíam esses métodos. Nenhuma exclusão nova foi criada.
- Adicionado teste de contrato de rotas para impedir a publicação futura dessas três rotas `DELETE` sem implementação.
- Atualizada a documentação técnica da arquitetura com o fluxo de requisição, limites atuais e direção de evolução.
- Criada descrição-base do portal e matriz inicial de regras de negócio para revisão antes da Etapa 02.
- Mantido o banco sem alterações de dados, migrations ou tabelas nesta etapa.

## Arquivos alterados

- `backend/laravel/routes/api.php`
- `backend/laravel/tests/Feature/RouteContractTest.php` (novo)
- `docs/technical/architecture.md`
- `docs/analise-portal-2026-09-12/02-descricao-e-regras-de-negocio.md` (novo)
- `docs/analise-portal-2026-09-12/06-relatorio-etapa-01.md` (novo)
- Artefatos de análise existentes em `docs/analise-portal-2026-09-12/`, incluindo inventário API, telas, schema e verificação de navegador.

As muitas exclusões e arquivos não rastreados já presentes no status Git pertencem à reorganização anterior do projeto e não foram revertidos nem tratados como parte desta etapa.

## Critério de classificação de funcionalidades

Nas avaliações seguintes, uma funcionalidade será classificada como **INCOMPLETA** enquanto qualquer parte complementar necessária para seu uso seguro ainda estiver pendente. Isso inclui dependências de tenancy, permissões, ownership, estados de negócio, persistência, integrações externas ou telas do frontend. A existência de controller, service, migration ou tela parcial não será considerada implementação concluída.

## Banco de dados

Nenhuma migration, tabela, coluna, índice ou dado foi alterado. A estrutura foi somente inspecionada: MySQL 8.4.11, 95 tabelas, 970 colunas, 148 FKs e 17 migrations aplicadas.

## Testes executados

- `php artisan test`: passou após a alteração, 18 testes e 54 assertions.
- `php artisan route:list --json` e inspeção dos action methods: 322 rotas carregadas e nenhum método ausente; as três rotas DELETE indevidas foram removidas.
- `php artisan migrate:status --no-ansi`: 17 migrations listadas como `Ran`, distribuídas nos batches 1 a 12; nenhuma pendente.
- `npm run lint:check` em `frontend/quasar`: passou após a alteração; 202 arquivos verificados.
- `npm run build` em `frontend/quasar`: passou após a alteração; SPA gerada em `frontend/quasar/dist/spa`.
- Verificação de navegador local: login e seis telas administrativas abriram sem respostas HTTP de erro ou exceções JavaScript capturadas.

## Problemas encontrados

- Tenant, permissões granulares e escopo por proprietário ainda não são aplicados uniformemente.
- Há conflitos entre permissões declaradas nas rotas, Requests e controllers.
- Detalhe de chamado carrega mensagens internas sem filtro específico para cliente.
- Há operações financeiras, automações, lembretes, PDF, WhatsApp, backup de arquivos e scheduler ainda parciais.
- A paginação do componente de lista não aproveita completamente o paginator da API.
- Há dashboards estáticos, formulários com IDs manuais e telas de preparação.
- O repositório está em estado Git de reorganização, com arquivos públicos antigos removidos e novas áreas não rastreadas.

## Pendências

- Definir se a primeira operação será interna, SaaS multiempresa ou híbrida.
- Aprovar matriz de perfis, escopos, estados e transições antes de implementar o fluxo comercial da Etapa 02.
- Planejar correções de tenant, autorização por propriedade, anexos privados e paginação em etapas próprias.

## Riscos para próximas etapas

Implementar novos módulos sobre escopos e papéis atuais pode causar acesso entre clientes/tenants. Implementar estados sem uma máquina de transição pode permitir aprovações, cancelamentos e baixas repetidas. Tratar serviços iniciais como integrações concluídas pode gerar perda de documentos, mensagens ou cobranças.

## Próxima etapa recomendada
ETAPA 02/24 — Fluxo Comercial e Operacional
