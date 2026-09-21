# RELATÓRIO — ETAPA 03/24

## Status
PARCIAL

## Regras analisadas

Foram revisados os fluxos existentes de lead, pipeline, orçamento, proposta, aceite digital e conversão. A base anterior já tinha uma classe inicial de transições, mas ainda permitia alterações sem histórico completo, aprovação concorrente, atualização de proposta aceita e carregamento de registros comerciais fora do tenant durante binding de rota.

## Regras implementadas

- Transições de lead, pipeline, orçamento e proposta passaram a ser validadas no backend.
- Lead ganhou histórico de status, motivo de perda/cancelamento e conversão com lock transacional.
- Oportunidade ganhou probabilidade, motivo de perda e reabertura controlada somente por administrador.
- Oportunidade perdida exige motivo.
- Orçamento aprovado não pode receber alteração ou item novo.
- Proposta aceita não pode ser sobrescrita.
- Alterações de proposta preservam snapshot na tabela de versões e incrementam a versão corrente.
- Aceites digitais registram versão, origem, usuário, data/hora, IP e user-agent já previstos pela estrutura existente.
- Auditoria foi adicionada às ações críticas de envio, aprovação, rejeição, atualização e conversão.
- Autorizações explícitas de tenant foram adicionadas aos recursos comerciais carregados por rota.

## Máquinas de estado

Lead: `new → contacted/qualified/lost/cancelled`, `contacted → qualified/proposal_sent/lost/cancelled`, `qualified → proposal_sent/lost/cancelled`, `proposal_sent → converted/lost/cancelled`.

Pipeline: `lead → contacted/proposal_sent/negotiation/won/lost`, com `lost → negotiation` permitido apenas para administrador e mediante reabertura controlada.

Orçamento e proposta: `draft → sent/cancelled`, `sent → approved/rejected/expired/cancelled`; estados finais não podem ser alterados arbitrariamente.

## Proteções de idempotência/concorrência

- Conversão usa `DB::transaction()` e `lockForUpdate()` no lead.
- Aprovação, rejeição e envio usam lock de linha e revalidação do estado dentro da transação.
- Conversão repetida retorna o cliente vinculado sem criar outro.
- Aprovação repetida retorna erro 422 e não cria novo aceite.
- Propostas aceitas ficam imutáveis; novas alterações exigem novo registro/versionamento conforme regra posterior.
- Itens de orçamento aprovado não podem ser criados, alterados ou excluídos.

Não foi executado um teste de carga concorrente real; os testes cobrem repetição de requisição e os locks foram aplicados nas operações críticas.

## Segurança e tenant

As consultas continuam usando `BelongsToTenant`. Além disso, controllers de lead, pipeline, orçamento e proposta validam explicitamente o `tenant_id` do recurso contra o usuário autenticado, com exceção de `super_admin`. Foi incluído teste de tentativa de acesso entre tenants.

## Arquivos alterados

- `backend/laravel/database/migrations/2026_09_14_000005_commercial_business_rules.php`
- `backend/laravel/app/Services/StatusTransitionService.php`
- `backend/laravel/app/Models/LeadStatusHistory.php`
- `backend/laravel/app/Models/ProposalVersion.php`
- `backend/laravel/app/Models/Lead.php`
- `backend/laravel/app/Models/ClientPipeline.php`
- `backend/laravel/app/Models/DigitalAcceptance.php`
- `backend/laravel/app/Models/Proposal.php`
- `backend/laravel/app/Http/Controllers/Api/LeadController.php`
- `backend/laravel/app/Http/Controllers/Api/ClientPipelineController.php`
- `backend/laravel/app/Http/Controllers/Api/QuoteController.php`
- `backend/laravel/app/Http/Controllers/Api/QuoteItemController.php`
- `backend/laravel/app/Http/Controllers/Api/ProposalController.php`
- `backend/laravel/app/Http/Requests/Lead/LeadRequest.php`
- `backend/laravel/routes/api.php`
- `backend/laravel/tests/Feature/CommercialFlowTest.php`

## Banco

Migration `2026_09_14_000005_commercial_business_rules` aplicada no MySQL local. Foram criados `lead_status_histories` e `proposal_versions`; adicionados `leads.loss_reason`, `client_pipeline.probability`, `client_pipeline.loss_reason`, e campos de tenant/version/origem em `digital_acceptances`.

## Testes

- `php artisan test`: 31 testes e 95 assertions aprovados.
- `npm run lint:check`: aprovado, 202 arquivos.
- `npm run build`: aprovado.
- `php artisan migrate:status`: migration `2026_09_14_000005` marcada como `Ran`.

## Pendências

- Máquina de estados completa para contratos e ordens de serviço permanece em etapa posterior.
- Não foi criado teste de carga/concurrency stress; somente locks e repetição de requisições foram testados.
- Frontend ainda não ganhou telas de histórico, versão, probabilidade ou motivos de perda nesta etapa.
- Aceite digital continua sendo registro de aceite no portal; não é assinatura eletrônica juridicamente qualificada.

## Próxima etapa
ETAPA 04/24 — Cliente 360° e Contratos
