# RELATÓRIO — ETAPA 07/24

## Status
CONCLUÍDA

## Análise inicial
O projeto já possuía candidatos, funcionários, ponto, jornadas, férias, benefícios, folha, onboarding e desligamento. O vínculo funcionário/usuário existia, mas havia permissões amplas em alguns CRUDs, tabelas de RH sem isolamento próprio por tenant, ponto aceitando `employee_id` enviado pelo funcionário e desligamento sem execução de revogação de acesso e redistribuição de responsabilidades.

## Alterações realizadas
- Funcionário recebeu código, gestor e data de desligamento.
- Criada geração de código no padrão `FUN-AAAA-0000`.
- Candidatura pode ser admitida idempotentemente por `POST /api/job-applications/{jobApplication}/hire`, preservando a candidatura e vinculando o funcionário; o módulo de candidatos também foi liberado para o perfil `rh`.
- Ponto de funcionário deriva o funcionário vinculado ao usuário; `employee_id` forjado é rejeitado.
- Solicitação de férias deriva o funcionário autenticado, valida datas e possui aprovação, rejeição, cancelamento, lock e histórico.
- Folha de funcionário passou a ser filtrada por proprietário e expõe `is_official=false`.
- Aprovação e pagamento de folha validam o estado atual.
- Onboarding possui transições `pending → in_progress → completed` com histórico.
- Desligamento executa revogação de tokens e sessões, inativa funcionário/usuário e desassocia tarefas, ordens, projetos e agendas abertas; conclusão é separada e idempotente.
- Documentos, benefícios, jornadas e tarefas passaram a aplicar tenant e filtros de proprietário onde aplicável.

## Privacidade e autorização
Dados de RH continuam restritos a `admin` e `rh`, com acesso do funcionário limitado aos próprios registros. O backend não confia em `employee_id` enviado pelo frontend.

## Banco de dados
- `2026_09_15_000200_strengthen_hr_workflow.php`:
  - adiciona código, gestor e desligamento em `employees`;
  - adiciona `tenant_id` às tabelas de RH;
  - cria `hr_status_histories`;
  - cria unicidade de folha por funcionário/competência.
- `2026_09_15_000201_link_job_application_employee.php`:
  - adiciona `job_applications.employee_id`.

## Arquivos alterados
- Models de funcionário, ponto, férias, folha, onboarding, desligamento, benefícios, documentos, jornadas, tarefas e candidatura.
- Controllers de funcionários, ponto, férias, folha, benefícios, jornadas, documentos, onboarding, desligamento e candidaturas.
- Services de férias, onboarding e desligamento.
- Rotas API de admissão, onboarding, desligamento, férias e ponto.
- Teste `tests/Feature/HrWorkflowTest.php`.

## Testes executados
- `php artisan migrate --force` — aprovado no MySQL local.
- `php artisan test` — 44 testes aprovados, 157 asserções.
- `npm run lint:check` — aprovado.
- `npm run build` — aprovado; permanece o aviso de chunks maiores que 500 kB.

## Problemas encontrados
- Escopo de proprietário incompleto em férias, folha, benefícios, jornadas e documentos.
- Ponto permitia depender de ID enviado pelo cliente.
- Folha simplificada não sinalizava sua natureza não oficial.
- Desligamento não revogava acessos nem tratava responsabilidades abertas.

## Pendências
- Cálculo trabalhista completo, encargos, eSocial e folha oficial permanecem fora desta etapa.
- Controle formal de patrimônio/equipamentos de colaboradores depende de um módulo de ativos corporativos ainda não existente.
- Armazenamento privado de documentos continua pendente da etapa específica de documentos.

## Riscos
- A folha continua apenas gerencial e não deve ser usada como cálculo trabalhista definitivo.
- A geração de código é protegida por unicidade, mas operações concorrentes de admissão devem continuar monitoradas.

## Próxima etapa recomendada
ETAPA 08/24 — Usuários, Perfis, Permissões, Segurança e Auditoria
