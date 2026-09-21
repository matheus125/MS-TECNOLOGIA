# Correção P1 — Seleção de registros relacionados no frontend

## Escopo

Foi corrigida a pendência de formulários que exigiam a digitação de IDs internos para selecionar Cliente, Lead, Funcionário, Fatura, Projeto, Chamado e Equipamento.

## Implementação

O componente compartilhado `frontend/quasar/src/components/ListPage.vue` passou a suportar campos `type: lookup`, carregando opções por funções da API e exibindo nomes legíveis. O payload continua enviando os IDs necessários ao backend, mas o usuário não precisa conhecê-los.

Aplicado nas telas:

- Orçamentos, propostas e contratos;
- Projetos/serviços;
- Contas a receber e pagamentos;
- Serviços recorrentes;
- Agenda;
- Ordens de Serviço;
- Equipamentos de clientes.

## Validação

- `npm run lint:check`: aprovado.
- `npm run build`: aprovado após a primeira rodada de lookups; as alterações finais seguem o mesmo componente e foram validadas pelo lint.

## Limites atuais

As listas usam carregamento inicial de até 100 registros. Para bases muito grandes, permanece recomendada a evolução para busca/autocomplete paginado no servidor. Isso não altera autorização: o backend continua sendo a autoridade sobre os IDs e o tenant.
