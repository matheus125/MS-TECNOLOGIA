# RELATÓRIO — ETAPA 02/24

## Status
PARCIAL

## Estado anterior

A Etapa 01 deixou tenancy, autenticação, escopo por tenant, armazenamento privado, idempotência financeira inicial e testes de contrato preparados. O fluxo comercial já possuía CRUDs de leads, pipeline, orçamentos, propostas e clientes, porém com autorizações restritas demais, conversão não idempotente e ausência de histórico de etapas.

## Alterações realizadas

- Permitidos os perfis `comercial` e `customer_success` nas validações aplicáveis de leads e clientes.
- Adicionada origem controlada de cliente (`lead`, `manual`, `site`, `importacao`, `indicacao`, `administrativo`, `customer_success`, `outro`).
- Conversão Lead → Cliente tornou-se transacional e idempotente; conversões repetidas retornam o cliente existente e evitam duplicidade por e-mail/documento.
- Pipeline passou a aceitar lead ou cliente e a registrar histórico de mudança de etapa.
- Criada validação de transições para pipeline, propostas e aprovações de orçamento.
- Aprovação repetida de orçamento/proposta retorna erro e não duplica aceite ou efeitos.
- Orçamentos passaram a suportar imposto e observações no cálculo do total.
- Propostas passaram a suportar vínculo com orçamento/oportunidade, versão e condições comerciais.

## Fluxos implementados/corrigidos

Lead → Cliente: implementado com preservação do lead original, vínculo `converted_client_id` e transação.

Lead → Oportunidade/Pipeline: implementado com `lead_id`, responsável, etapa, valor estimado, previsão, origem e histórico de etapa. O campo explícito de probabilidade ainda não existe e permanece pendente.

Oportunidade → Orçamento → Aprovação: implementado nos endpoints existentes com itens, cálculo de subtotal/desconto/imposto/total, validade e transição segura.

Orçamento/Proposta → Contrato: a transição continua disponível pelos endpoints existentes; criação e regras completas de contrato permanecem para etapa posterior.

## Arquivos alterados

- `backend/laravel/database/migrations/2026_09_14_000004_complete_commercial_flow.php`
- `backend/laravel/app/Models/Client.php`
- `backend/laravel/app/Models/ClientPipeline.php`
- `backend/laravel/app/Models/ClientPipelineHistory.php`
- `backend/laravel/app/Models/Quote.php`
- `backend/laravel/app/Models/Proposal.php`
- `backend/laravel/app/Http/Controllers/Api/LeadController.php`
- `backend/laravel/app/Http/Controllers/Api/ClientPipelineController.php`
- `backend/laravel/app/Http/Controllers/Api/QuoteController.php`
- `backend/laravel/app/Http/Controllers/Api/ProposalController.php`
- `backend/laravel/app/Http/Requests/Client/ClientRequest.php`
- `backend/laravel/app/Http/Requests/Lead/LeadRequest.php`
- `backend/laravel/app/Http/Requests/Quote/QuoteRequest.php`
- `backend/laravel/app/Http/Requests/QuoteItem/QuoteItemRequest.php`
- `backend/laravel/app/Services/StatusTransitionService.php`
- `backend/laravel/tests/Feature/CommercialFlowTest.php`

## Banco de dados

Migration `2026_09_14_000004_complete_commercial_flow` aplicada no MySQL local. Foram adicionados `clients.origin`, `client_pipeline.lead_id`, tabela `client_pipeline_histories`, `quotes.tax`, `quotes.notes`, e os vínculos/versão/condições de `proposals`.

## Testes executados

- `php artisan test`: 28 testes, 84 assertions, todos aprovados.
- `npm run lint:check`: aprovado, 202 arquivos verificados.
- `npm run build`: aprovado, SPA gerada.
- `php artisan migrate:status`: migrations até `2026_09_14_000004` marcadas como `Ran`.

## Problemas encontrados

- O frontend ainda possui formulários que dependem de IDs internos em alguns fluxos.
- A paginação backend já existe, mas a integração completa de paginação e filtros no componente frontend não foi alterada nesta etapa.
- Probabilidade explícita da oportunidade e versionamento visual de proposta ainda não possuem tela dedicada.

## Pendências

- Implementar seleção por nome/documento no frontend.
- Completar paginação, filtros e telas de detalhe do fluxo comercial.
- Criar regras completas de geração de contrato, projeto/serviço, faturamento e pós-venda.
- Aplicar máquina de estados também às rotinas de contrato e ordem de serviço.

## Riscos

O campo `client_id` existente em `client_pipeline` precisou tornar-se opcional para permitir oportunidades originadas somente de lead. Dados antigos devem ser revisados antes de relatórios que assumam cliente obrigatório. A classificação continua PARCIAL porque as telas e as regras complementares ainda não cobrem todo o fluxo ponta a ponta.

## Próxima etapa recomendada
ETAPA 03/24 — Regras de Negócio do Fluxo Comercial
