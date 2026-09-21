# RELATÓRIO — ETAPA 14/24

## Status

CONCLUÍDA

## Escopo

Foi reforçada a segurança do Portal do Cliente no backend. O servidor
continua sendo a autoridade para identificar os clientes vinculados ao
usuário autenticado; valores `client_id` enviados pelo navegador não podem
ampliar esse escopo.

## Alterações realizadas

- Cliente não pode criar ou alterar orçamento; pode apenas consultar e usar
  as ações de aprovação/rejeição já existentes, protegidas por estado,
  transação e idempotência.
- Atualização de mensagens do cliente foi restringida a suporte/admin.
- Listagem, consulta e criação de mensagens no portal são vinculadas ao
  cliente autenticado.
- Cliente não pode baixar anexos de mensagens internas de chamados.
- `message_id` de anexos precisa pertencer ao chamado informado.
- Criação de equipamento no portal deriva o cliente do usuário autenticado.
- Cliente não pode alterar equipamento de outro cliente.
- Criação e alteração de agendamentos respeitam o cliente autorizado.
- Avaliações do portal passaram a listar e gravar somente para o cliente
  autenticado.
- Criado relacionamento `client_user` para preparar múltiplos usuários na
  mesma empresa cliente, preservando a relação legada `clients.user_id`.

## Dados protegidos

- Faturas, pagamentos, contratos, propostas, projetos, serviços, chamados,
  equipamentos e documentos continuam usando os escopos de cliente já
  existentes nos respectivos controllers.
- Documentos do cliente exigem visibilidade `client`, vínculo com cliente
  autorizado e armazenamento privado.
- Mensagens internas e anexos internos não são retornados ou baixados pelo
  portal.
- Operações críticas continuam registradas na auditoria existente.

## Testes executados

- `ClientPortalSecurityTest`: **3 testes, 7 asserções — aprovados**.
- `php artisan test`: **66 testes, 225 asserções — aprovados**.
- PHP lint e carregamento das rotas: aprovados.
- `npm run lint:check`: aprovado.
- `npm run build`: aprovado, com aviso não bloqueante de chunks grandes.

## Arquivos alterados

- Controllers de orçamento, mensagens, chamados, avaliações, agendamentos e
  equipamentos.
- `Client.php` e `User.php`.
- Migration `2026_09_16_000002_create_client_user_pivot_table.php`.
- `ClientPortalSecurityTest.php`.

## Pendências reais

- Migrar progressivamente as consultas de todos os módulos de cliente para o
  novo pivot `client_user`; nesta etapa ele foi criado como preparação e a
  compatibilidade com `user_id` foi preservada.
- Revisar telas específicas do portal para garantir que exibam os novos
  dados de paginação e estados sem depender de IDs digitados.

## Próxima etapa

ETAPA 15/24.
