# RELATÓRIO — ETAPA 08/24

## Status
PARCIAL

## Análise inicial
O projeto já possuía os perfis previstos, middleware de papel, middleware `permission`, tabelas de permissões, sessões, eventos de segurança e auditoria. Entretanto, o middleware granular não estava aplicado às rotas de negócio; auditoria e notas internas não possuíam isolamento próprio por tenant; e alguns currículos, propostas e anexos eram armazenados no disco público.

## Alterações realizadas
- `CheckPermission` passou a converter automaticamente métodos HTTP em ações granulares (`view`, `create`, `update`, `delete`) quando a rota usa `permission:modulo`.
- Aplicadas permissões granulares às rotas de clientes, chamados, propostas, leads, orçamentos, faturas, funcionários, documentos, auditoria, eventos de segurança e administração de permissões.
- Criada matriz inicial de permissões `modulo.acao` para os dez perfis previstos.
- Criadas permissões para clientes, leads, propostas, contratos, chamados, faturas, pagamentos, funcionários, tarefas, ponto, férias, folha, documentos, auditoria, segurança, tenants e planos.
- Auditoria, eventos de segurança, sessões e notas internas passaram a possuir `tenant_id` e escopo global de tenant.
- Operações de clientes passaram a registrar criação, alteração e inativação em auditoria.
- Currículos, arquivos de propostas, anexos de tarefas e PDFs gerados passaram a usar o disco privado `local`.
- Anexos de chamados e tarefas passaram a possuir tenant e proteção contra acesso direto entre tenants.
- Criados testes de permissão negada, notas internas e tentativas de IDOR.

## Perfis e permissões
Os perfis continuam sendo:

`super_admin`, `admin`, `cliente`, `suporte`, `financeiro`, `funcionario`, `rh`, `comercial`, `customer_success`, `compliance`.

`super_admin` e `admin` mantêm o acesso administrativo amplo existente. Os demais perfis recebem permissões granulares por módulo, com possibilidade de negação direta por usuário.

## Tenant e owner scope
- Models protegidos por `BelongsToTenant` filtram auditorias, sessões, notas e anexos pelo tenant atual.
- Model binding impede acesso direto a registros de outros tenants ou retorna bloqueio de autorização.
- Cliente continua limitado aos próprios registros nas áreas já implementadas.
- Funcionário continua limitado aos próprios recursos nas áreas de RH e ponto.

## Arquivos
Currículos, propostas, anexos de tarefas, anexos de chamados e PDFs são gravados no disco privado e entregues somente por endpoints autenticados/autorizados.

## Auditoria
Registros de auditoria agora incluem tenant, usuário, ação, módulo, recurso relacionado, ID, IP, user-agent e valores anteriores/novos quando o controller fornece essas informações.

## Banco de dados
- `2026_09_15_000400_enforce_permissions_and_audit_scope.php`:
  - adiciona tenant a auditoria, eventos, sessões e notas;
  - cria permissões e vínculos de papéis.
- `2026_09_15_000401_scope_private_attachments.php`:
  - adiciona tenant aos anexos de chamados e tarefas;
  - faz backfill a partir do registro pai.

## Testes executados
- `php artisan migrate --force` — aprovado no MySQL local.
- `php artisan test` — 47 testes aprovados, 160 asserções.
- `npm run lint:check` — aprovado.
- `npm run build` — aprovado; aviso existente de chunks maiores que 500 kB.

## Problemas encontrados
- Permissões granulares existiam, mas não eram aplicadas às rotas.
- Arquivos sensíveis estavam em disco público.
- Auditoria, eventos e notas não possuíam isolamento explícito por tenant.
- Havia risco de IDOR em anexos sem escopo próprio.

## Pendências
- A matriz granular ainda precisa ser aplicada a todas as rotas restantes do portal; nesta etapa foram cobertos os módulos críticos e de maior risco.
- Exportações, jobs e alguns módulos legados ainda dependem principalmente de middleware de papel e devem receber mapeamento granular dedicado.
- Recuperação de senha e autenticação multifator continuam dependentes das regras específicas de segurança da próxima evolução.

## Riscos
- Rotas legadas protegidas somente por papel ainda precisam de revisão individual para eliminar divergências entre papel e permissão.
- Arquivos públicos de branding, como logo e configurações institucionais, permanecem públicos por finalidade visual.

## Próxima etapa recomendada
ETAPA 09/24 — SaaS, Empresas, Planos, Assinaturas e Super Admin
