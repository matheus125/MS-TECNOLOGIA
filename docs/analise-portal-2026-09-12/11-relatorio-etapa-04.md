# RELATÓRIO — ETAPA 04/24

## Status
PARCIAL

## Estado anterior

Cliente já era uma entidade separada de User, possuía origem e relações básicas com tickets e faturas. Contratos tinham CRUD, renovação que sobrescrevia o registro anterior e estados reduzidos (`draft`, `active`, `expired`, `cancelled`). Não havia endpoint consolidado de visão 360°, histórico de contrato ou versionamento contratual.

## Cliente 360°

Criado `GET /api/clients/{client}/360`, que consulta as relações oficiais existentes e retorna resumo, comercial, contratos, projetos/serviços, suporte, ordens de serviço, equipamentos, financeiro, documentos e atividades. Os dados não são duplicados; cada seção consulta seu model de origem.

Cliente autenticado só acessa o próprio registro. Usuários internos continuam sujeitos a papel e tenant.

## Contratos

Consolidados número, cliente, tipo, período, valor, periodicidade, condições, responsável, arquivo, status, histórico, versões e vínculo de renovação. A numeração automática segue `CTR-AAAA-NNNN` e não é usada como mecanismo de autorização.

Renovação agora cria um novo ciclo com `renewed_from_id`, preservando o contrato original. Alterações em contrato ativo ou aceito geram snapshot em `contract_versions`.

## Estados

Estados adotados:

`draft → awaiting_acceptance → active → suspended/closed/expired/cancelled`

`suspended → active/closed/cancelled`

Estados finais não permitem alterações arbitrárias. O envio para aceite e o aceite digital são operações separadas. Aceite repetido retorna o registro existente.

## Arquivos alterados

- `backend/laravel/database/migrations/2026_09_14_000006_client_360_contract_rules.php`
- `backend/laravel/app/Models/Client.php`
- `backend/laravel/app/Models/Contract.php`
- `backend/laravel/app/Models/ContractStatusHistory.php`
- `backend/laravel/app/Models/ContractVersion.php`
- `backend/laravel/app/Http/Controllers/Api/ClientController.php`
- `backend/laravel/app/Http/Controllers/Api/ContractController.php`
- `backend/laravel/app/Http/Requests/Contract/ContractRequest.php`
- `backend/laravel/app/Services/StatusTransitionService.php`
- `backend/laravel/routes/api.php`
- `backend/laravel/tests/Feature/Client360ContractTest.php`

## Banco

Migration `2026_09_14_000006_client_360_contract_rules` aplicada no MySQL local.

Criados:

- `contract_status_histories`;
- `contract_versions`.

Adicionados em `contracts`:

- `contract_type`;
- `periodicity`;
- `conditions`;
- `responsible_user_id`;
- `renewed_from_id`;
- `accepted_at`.

## Testes

- `php artisan test`: 34 testes e 112 assertions aprovados.
- `Client360ContractTest`: cliente manual, visão 360, aceite, renovação, cancelamento e isolamento.
- `npm run lint:check`: aprovado, 202 arquivos.
- `npm run build`: aprovado.
- `php artisan route:list --json`: rotas carregadas sem erro.
- `php artisan migrate:status`: migration `2026_09_14_000006` marcada como `Ran`.

## Pendências

- Integração das telas frontend com o endpoint 360.
- Abas frontend de histórico e versões contratuais.
- Regras específicas de serviços e ordens de serviço serão aprofundadas na próxima etapa.
- Assinatura eletrônica juridicamente qualificada não foi introduzida; o sistema registra aceite digital com evidências técnicas.

## Próxima etapa

ETAPA 05/24 — Projetos, Serviços e Ordens de Serviço
