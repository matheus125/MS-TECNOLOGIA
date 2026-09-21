# RELATÓRIO — ETAPA 13/24

## Status

CONCLUÍDA

## Escopo executado

Os indicadores do dashboard e dos relatórios passaram a expor metadados
operacionais (`source`, `formula`, `period`, `filter/scope`, `states` e
`updated_at`) e a calcular valores a partir das fontes existentes. O escopo
foi mantido no backend e não houve alteração em `public-site/`.

## Indicadores implementados

- Comercial: leads, conversão, pipeline aberto, pipeline ponderado, ticket
  médio e perdas.
- Financeiro: vendido, faturado, recebido, pendente e vencido, usando faturas
  e pagamentos confirmados.
- Suporte: volume, primeira resposta, resolução e conformidade de SLA.
- CSAT permanece `null` e identificado como `source_not_available`, pois não
  existe fonte de avaliação aplicável para calcular esse KPI sem inventar
  dados.
- Metas: `actual` é calculado por tipo (pagamentos confirmados, chamados ou
  tarefas concluídas), com período, fórmula, fonte, escopo e status de alcance.

## Relatórios e exportações

- Relatórios passaram a aplicar `date_from`, `date_to`, status, cliente e
  funcionário nas consultas correspondentes.
- Exportações CSV deixaram de limitar o resultado aos primeiros registros e
  passaram a transmitir o conjunto completo em lotes.
- Não foram adicionados XLSX ou PDF onde não havia implementação real.

## Arquivos alterados

- `backend/laravel/app/Services/DashboardMetricsService.php`
- `backend/laravel/app/Services/GoalActualMetricsService.php`
- `backend/laravel/app/Http/Controllers/Api/DashboardController.php`
- `backend/laravel/app/Http/Controllers/Api/GoalController.php`
- `backend/laravel/app/Http/Controllers/Api/ReportExportController.php`
- `backend/laravel/app/Models/Goal.php`
- `backend/laravel/database/migrations/2026_09_16_000001_add_tenant_to_goals_table.php`
- `backend/laravel/tests/Feature/DashboardMetricsTest.php`

## Banco de dados

Foi criada migration para adicionar `tenant_id` à tabela `goals`, com chave
estrangeira e índice. O model `Goal` passou a aplicar o escopo de tenant.
Nenhuma tabela existente foi recriada ou removida.

## Testes executados

- `php artisan test --filter=DashboardMetricsTest`: 3 testes, 12 asserções,
  aprovados.
- `php artisan test`: **63 testes, 218 asserções**, aprovados.
- `php -l` nos arquivos PHP alterados: aprovado.
- `npm run lint:check`: aprovado.
- `npm run build`: aprovado. O Quasar exibiu apenas o aviso já conhecido de
  chunks maiores que 500 kB.

## Problemas encontrados

- Não existe fonte de CSAT suficiente para calcular esse indicador.
- A DRE contábil oficial não foi criada: regime, período e fórmulas contábeis
  ainda não estão definidos.
- O dashboard ainda mantém o bloco `summary` legado para compatibilidade; os
  KPIs oficiais ficam no bloco `kpis` com metadados.

## Pendências reais

- Definir fonte e regra de coleta de CSAT.
- Especificar regime e fórmulas da DRE antes de classificá-la como oficial.
- Adicionar XLSX/PDF somente quando houver uma implementação binária e
  verificável desses formatos.
- Revisar dashboards específicos de cada perfil para consumirem o bloco
  `kpis` conforme suas fontes oficiais.

## Riscos

- Metas antigas sem `tenant_id` ficam fora do escopo de um tenant após a
  migration, evitando vazamento entre empresas; esses registros precisam ser
  associados explicitamente ao tenant correto.
- O aviso de chunks grandes do frontend não impede o build, mas pode afetar o
  tempo de carregamento de alguns dashboards.

## Próxima etapa

ETAPA 14/24.
