# Auditoria completa de pendências — etapas 01–24

Data da revisão: 16/09/2026.

Esta auditoria consolida os relatórios anteriores com o estado atual do código. Itens históricos que já foram corrigidos não são repetidos como pendência aberta.

## Evidências executadas

- Backend: 90 testes e 318 asserções aprovados.
- Migrations: todas aplicadas.
- Frontend: lint e build aprovados; build mantém aviso de chunks grandes.
- Backup local FULL: gerado e validado em `isolated_dry_run`.
- Release check: `BLOCKED` apenas por segredo/provider de webhook ausente.
- Rotas autenticadas auditadas: 329 rotas; 45 usam `CheckPermission` granular e as demais dependem de papel, owner scope ou autorização interna. A matriz completa ainda precisa de revisão sistemática.

## Pendências P0 — impedem produção

1. Configurar `PAYMENT_WEBHOOK_SECRET` e provider/gateway real, com assinatura, replay protection, retry e confirmação real de pagamento.
2. Repetir backup e restauração em ambiente de produção/homologação MySQL. O restore local isolado foi validado, mas não substitui a restauração do banco de produção.
3. Executar UAT formal da matriz perfil × recurso × ação, incluindo tenant cruzado, IDOR, arquivos privados, notas internas e cliente/funcionário.
4. Aplicar e revisar permissões granulares em todas as rotas críticas. A auditoria encontrou 329 endpoints autenticados, 45 com `CheckPermission` e 284 dependentes de papel, owner scope ou autorização interna; a matriz completa ainda precisa ser verificável.
5. Executar concorrência real com MySQL e workers para pagamentos, consumo de estoque, conversão de lead, atribuição de fila, ativação SaaS e replay de webhook.
6. Validar configuração produtiva real: HTTPS, CORS permitido, secrets externos, worker supervisionado, scheduler, logs, storage, cache, limites de rate e rollback.

## Pendências P1 — fluxo principal

1. Executar UAT ponta a ponta de comercial, Cliente 360, contratos, projetos, suporte/OS, financeiro, SaaS, RH, privacidade e portal do cliente.
2. Confirmar no frontend seleção por nome/documento, paginação completa, telas de histórico, versões de proposta/contrato, probabilidade e motivo de perda.
3. Homologar máquina de estados e histórico visual de contratos, propostas, chamados e ordens de serviço.
4. Reconciliar saldos históricos de estoque e formalizar reserva, consumo concorrente e devolução por movimento real.
5. Implementar horário útil, pausas e regras contratuais de SLA; distribuir chamados por capacidade de equipe.
6. Versionar artigos da base de conhecimento e completar anexos de tarefas com download autorizado.
7. Integrar transferência/reavaliação de tarefas no desligamento de funcionário.
8. Completar regras trabalhistas de folha, encargos, férias, eSocial e homologação de privacidade de RH. A folha atual não é oficial.
9. Definir timeout de sessão, revogação global e entrega real do fluxo de recuperação de senha; MFA ainda não está implementado.
10. Configurar políticas de retenção LGPD por tenant e validação forte de identidade; exportação ainda não é um arquivo assinado.
11. Configurar e homologar providers de e-mail e WhatsApp; estados preparados/enviados não comprovam entrega externa.
12. Expandir automações suportadas e validar ações rejeitadas, retries e execução por fila.
13. Implementar lembretes específicos de agenda e janelas de renovação quando os providers estiverem disponíveis.
14. Criar entidade e fluxo explícito para solicitação de cancelamento do cliente, se o negócio exigir esse sinal de churn.
15. Definir fonte de uso externo para saúde do cliente; atualmente Customer Success usa somente dados internos.
16. Definir regime e fórmulas da DRE, fonte de CSAT e homologar dashboards/KPIs por perfil.
17. Entregar XLSX/PDF de relatórios somente após implementação binária e testes dos formatos.
18. Validar upgrade de migrations em cópia de banco existente, além do fresh install já exercitado.
19. Completar seleção de tenant no frontend e migração de todos os fluxos para o pivot `client_user` para múltiplos usuários do mesmo cliente.

## Pendências P2/P3 — evolução

1. Profiling de Customer Success, dashboards e relatórios em volume representativo; reduzir materializações em memória quando houver evidência.
2. Reduzir chunks grandes do frontend e avaliar code splitting.
3. Configurar suíte E2E/mobile e executar os roteiros UAT com tester, data e evidência.
4. Criar OAuth/tokens de terceiros com scopes e versionamento de API.
5. Integrar Google Calendar/Outlook caso seja requisito confirmado.
6. Criar módulo formal de ativos corporativos para patrimônio de funcionários.
7. Automatizar renovação, retentativas e cobrança recorrente após provider real.

## Itens já corrigidos desde relatórios anteriores

- Escopo tenant e migrations incrementais dos principais domínios.
- Pagamentos parciais, idempotência, overpayment e estorno.
- Auditoria com request ID.
- Arquivos de documentos, propostas, chamados e tarefas em storage privado.
- Backup FULL local e restore isolado.
- Efeito colateral de `GET /api/invoices` removido; vencimento agora é job agendado.
- Fallback local do frontend e tipos inválidos da tela de configurações corrigidos.
- Rotas DELETE sem implementação removidas.

## Decisão

O sistema permanece **NÃO PRODUCTION READY** até os seis itens P0 serem executados e evidenciados. A lista não deve ser encerrada apenas por build ou testes automatizados aprovados.
