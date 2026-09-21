# Descrição-base do portal e regras para revisão

Este texto descreve o comportamento que o código atual sugere. Os trechos marcados como **decisão** precisam ser aprovados antes de virarem implementação. Ele serve como base de produto para as etapas seguintes e não declara funcionalidades futuras como concluídas.

## Descrição do produto

O Portal MS Tecnologia é uma aplicação autenticada para centralizar o relacionamento com clientes, a operação de serviços, o atendimento técnico, a gestão financeira e os processos internos da empresa. O site institucional gera entradas públicas; a API Laravel valida, autoriza, aplica regras e audita; o portal Quasar apresenta as operações de cada perfil; o MySQL mantém os dados.

O sistema poderá operar para a própria MS Tecnologia ou como uma plataforma multiempresa. A decisão deve ser formalizada antes de habilitar novos tenants: **[ ] uso interno  [ ] SaaS multiempresa desde a primeira entrega  [ ] ambos com implantação gradual**.

## Perfis

`super_admin` administra a plataforma e seus tenants; `admin` administra uma empresa; `cliente` acompanha seus próprios dados e serviços; `suporte` atende chamados e ordens; `financeiro` cuida de faturamento e tesouraria; `funcionario` executa tarefas e serviços atribuídos; `rh` administra pessoas; `comercial` conduz leads e oportunidades; `customer_success` acompanha saúde e renovação; `compliance` trata privacidade, auditoria e segurança.

Para cada perfil, deve existir uma matriz de ações (listar, consultar, criar, editar, aprovar, cancelar, exportar e administrar). O papel sozinho não deve conceder acesso a registros de outro tenant, cliente ou funcionário sem uma regra explícita.

## Fluxo comercial e de relacionamento

Uma entrada pode nascer de `manual`, `lead`, `site`, `importacao`, `indicacao`, `administrativo`, `customer_success` ou `outro`. O cadastro manual de Cliente é válido sem Lead.

O fluxo sugerido é:

```text
Lead -> Oportunidade -> Orçamento -> Proposta -> Aprovação
                                      -> Cliente -> Contrato
                                               -> Projeto/Serviço
```

Regras para confirmar:

1. Lead convertido deve guardar a origem e não gerar cliente duplicado para o mesmo documento/e-mail sem confirmação.
2. Cliente criado manualmente deve manter `origin=manual` e poder receber um usuário de acesso depois.
3. Orçamento em rascunho pode ser editado; enviado fica sujeito à validade; aprovado ou rejeitado não deve ser alterado sem revisão/versionamento.
4. Aprovação deve registrar usuário, data, IP, versão e aceite digital quando exigido.
5. Proposta aprovada pode originar contrato apenas por ação autorizada; o sistema não deve criar contrato implicitamente sem decisão.
6. Contrato deve ter ciclo claro: rascunho, ativo, expirado, cancelado e renovado/versionado.

## Atendimento e operação

Um chamado deve registrar cliente, assunto, categoria, prioridade, responsável, SLA, mensagens públicas, notas internas e histórico de estado. Cliente só enxerga mensagens públicas do próprio vínculo. Suporte pode triar, atribuir, iniciar, responder, resolver e fechar; cada transição deve registrar quem mudou e quando.

Quando o chamado exigir trabalho técnico, pode gerar Ordem de Serviço. A OS deve vincular responsável, equipamento, agenda, materiais, laudo e estado. A saída de estoque precisa ser transacional, impedir saldo negativo e ser idempotente para não consumir material duas vezes.

Estados e transições precisam ser definidos antes da implementação detalhada. Exemplo: chamado `aberto -> em atendimento -> aguardando cliente -> resolvido -> fechado`; OS `aberta -> em execução -> concluída -> cancelada`. Estados finais não devem voltar arbitrariamente para estados iniciais.

## Financeiro

Fatura pertence a um cliente e pode ser avulsa ou originada de serviço recorrente. Estados mínimos sugeridos: `pendente`, `vencida`, `paga`, `cancelada`. Pagamentos devem registrar valor, data, método e transação; a soma confirmada deve determinar saldo, pagamento parcial e quitação. Baixa, cancelamento e estorno devem ser idempotentes e auditados.

Faturas recorrentes devem gerar uma única cobrança por serviço e referência de competência. Lembretes devem ser entregues por canal configurado e manter tentativa, sucesso e falha; criar apenas uma linha pendente não deve ser descrito como envio.

## Pessoas, documentos e comunicação

Funcionários têm cadastro, vínculo de usuário, tarefas, ponto, férias, benefícios, folha e documentos. O funcionário deve acessar somente seus próprios registros; RH/admin aplicam aprovações. A folha atual é um cálculo inicial e não deve ser tratada como folha legal completa sem regras tributárias, fechamento e integração definidos.

Documentos restritos devem ficar em armazenamento privado, com download autorizado pela API. Templates geram documentos; a extensão e o conteúdo devem refletir o formato real. Comunicação deve distinguir notificação interna, e-mail, WhatsApp preparado e mensagem efetivamente entregue.

## LGPD, auditoria e SaaS

Solicitações de acesso, correção, exportação, exclusão e revogação de consentimento devem ter prazo, responsável, evidência e encerramento. Auditoria não deve ser apagada junto com o registro operacional sem política de retenção.

Se o modo SaaS for aprovado, todo registro de domínio deve pertencer a um tenant ou ser explicitamente global. O tenant deve ser obtido da sessão/contexto autorizado; nunca de um `tenant_id` livre enviado pelo cliente. Plano, limites, assinatura, cobrança e ativação precisam ser transacionais e impedir repetição.

## Indicadores de pronto

Uma funcionalidade só deve ser marcada como pronta quando houver: fluxo definido, autorização no backend, validação, estado e transições, persistência com FK/índice quando aplicável, auditoria, tratamento de erro, tela utilizável e teste do caminho permitido e negado. Build, tela ou tabela isolada não são critérios suficientes.
