# RELATÓRIO — ETAPA 16/24

## Status

CONCLUÍDA

## Alterações realizadas

- Mantida separação entre equipamento do cliente e item de estoque.
- Saldo de estoque passou a ser derivado dos movimentos ativos.
- Alteração direta de `quantity` em item existente foi bloqueada.
- Criação de item com saldo inicial gera movimento `ENTRY`.
- Movimentos aceitam `ENTRY`, `EXIT`, `OS_CONSUMPTION`,
  `POSITIVE_ADJUSTMENT`, `NEGATIVE_ADJUSTMENT` e `RETURN`, preservando os
  aliases legados `in`, `out` e `adjustment`.
- Saídas verificam saldo dentro de transação e lock pessimista.
- Consumo de material em OS cria item e movimento de forma atômica.
- Consumo repetido do mesmo item na mesma OS é rejeitado.
- Movimentos não são apagados; foi criado estorno com motivo, usuário e data.
- Equipamentos continuam vinculados a chamados, OS e histórico de manutenção.
- Estoque e movimentos passaram a possuir escopo de tenant.

## Banco de dados

Migration criada:

- `2026_09_16_000004_scope_stock_movements`

Adicionados escopo de tenant para estoque/movimentos e campos de estorno em
`stock_movements`.

## Arquivos principais

- `StockBalanceService.php`
- `StockItemController.php`
- `StockMovementController.php`
- `ServiceOrderController.php`
- `StockItemRequest.php`
- `StockMovementRequest.php`
- `StockItem.php`
- `StockMovement.php`
- `SupportTicket.php`
- `routes/api.php`
- `StockWorkflowTest.php`

## Testes executados

- Testes específicos de estoque: **3 testes, 13 asserções — aprovados**.
- Suíte backend completa: **72 testes, 251 asserções — aprovada**.
- PHP lint: aprovado.
- Frontend lint: aprovado.
- Frontend build: aprovado, com aviso não bloqueante de chunks grandes.

## Pendências reais

- Importação/conciliação de saldos históricos existentes ainda precisa ser
  executada em ambiente controlado para garantir que todos os registros
  antigos possuam movimentos equivalentes.
- Reserva de estoque e devolução automática por cancelamento de OS não foram
  implementadas; devoluções exigem o endpoint de movimento `RETURN`.
- Teste de concorrência multi-processo depende de banco MySQL persistente;
  os locks transacionais foram implementados e os testes locais validam a
  atomicidade em SQLite.

## Próxima etapa

ETAPA 17/24.
