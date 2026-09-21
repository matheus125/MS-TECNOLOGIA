# RELATÓRIO — ETAPA 05/24

## Status

CONCLUÍDA

## Alterações

- Projetos passaram a registrar histórico de status e transições permitidas.
- Ordens de serviço receberam vínculo opcional com projeto, diagnóstico, execução e aceite.
- OS passou a exigir início antes da finalização e relatório técnico na conclusão.
- Aceite de OS foi incluído com registro digital idempotente.
- Serviços recorrentes passaram a proteger a competência de faturamento com transação, lock e constraint única.
- Vínculos de materiais e equipamentos existentes foram preservados.

## Banco

- Migration `2026_09_15_000000_strengthen_operational_workflow` aplicada.
- Migration `2026_09_15_000001_link_project_work_items` aplicada.
- Adicionados campos operacionais em `service_orders`.
- Adicionado vínculo opcional de tarefas internas com projetos.
- Criada `operational_status_histories`.
- Criado índice único de competência em `invoices` para serviços recorrentes.

## Testes

- Suíte backend: 37 testes, 37 aprovados, 127 asserções.
- Testes específicos da etapa: 3 testes, 3 aprovados, 15 asserções.
- Frontend `npm run lint:check`: aprovado.
- Frontend `npm run build`: aprovado.

## Pendências

- Integração completa com estoque permanece planejada para a ETAPA 16.
- Faturamento automático de OS não foi criado; a conclusão apenas registra o ciclo operacional.
- Relatórios e PDFs operacionais permanecem nos módulos existentes.
