# Roadmap e MVP — MS Tecnologia

Atualizado na ETAPA 22/24. A classificação abaixo separa existência de código de evidência de integração, testes, homologação e operação.

| Módulo | Implementado | Integrado | Testado | Homologado | Production Ready | Pendências | Prioridade |
|---|---:|---:|---:|---:|---:|---|---|
| Segurança, autenticação e tenant | Sim | Sim | Sim | Não | Não | UAT, MySQL/produção e revisão final de permissões | P0 |
| CRM/comercial | Sim | Sim | Sim | Não | Não | Roteiro ponta a ponta e validação de dados reais | P1 |
| Cliente 360 e contratos | Sim | Sim | Sim | Não | Não | Aceite UAT e política operacional de documentos | P1 |
| Projetos, serviços e OS | Sim | Sim | Sim | Não | Não | Homologação do fluxo de estoque/aceite | P1 |
| Suporte, filas e SLA | Sim | Sim | Sim | Não | Não | Concorrência real de atribuição e UAT | P1 |
| Financeiro e pagamentos | Sim | Sim | Sim | Não | Não | Gateway real, conciliação operacional e restore | P0 |
| RH e autoatendimento | Sim | Sim | Sim | Não | Não | Homologação trabalhista e privacidade operacional | P1 |
| SaaS e Super Admin | Sim | Sim | Sim | Não | Não | Provider de pagamento, segredo e ativação em ambiente real | P0 |
| Documentos e comunicação | Parcial | Parcial | Sim | Não | Não | Providers reais, retenção e validação operacional | P1 |
| Privacidade/LGPD | Sim | Sim | Sim | Não | Não | UAT de titular, evidências e política de retenção | P1 |
| Customer Success | Sim | Sim | Sim | Não | Não | UAT de saúde/renovação e dados operacionais | P2 |
| BI e relatórios | Sim | Sim | Sim | Não | Não | Homologar fórmulas e exportações com usuários | P2 |
| Backups e restauração | Parcial | Parcial | Parcial | Não | Não | Restauração efetiva/isolada, retenção e evidência | P0 |
| Frontend Quasar | Sim | Sim | Sim | Não | Não | E2E, mobile e UAT visual | P1 |

## MVP apto para primeira entrega

O MVP pode conter o portal autenticado com clientes, comercial, contratos, suporte, OS, financeiro, RH, privacidade e SaaS somente depois que os gates P0 forem aprovados. No estado atual, o MVP está **tecnicamente implementado e testado**, mas **não está homologado nem production ready**.

Não entram como promessa de primeira entrega: pagamento sem gateway configurado, entrega real de e-mail/WhatsApp sem provider, restauração não validada, folha oficial sem regras trabalhistas completas e exportações que não tenham formato implementado.

## Prioridades

### P0 — bloqueadores de segurança/operação

- Executar o `php artisan ms:release-check` em ambiente de produção.
- Configurar `PAYMENT_WEBHOOK_SECRET` e provider de pagamento.
- Gerar backup válido e executar restauração isolada com evidência.
- Executar matriz de tenant, permissões, IDOR, arquivos e notas internas em homologação.
- Garantir `APP_DEBUG=false`, queue worker, storage privado e rollback antes do release.
- Validar concorrência real de pagamentos, consumo de estoque, ativação SaaS e replay de webhook.

### P1 — fluxo principal

- Executar UAT comercial, suporte/OS, financeiro, SaaS, portal e RH.
- Validar migrations de upgrade em cópia de banco existente.
- Homologar documentos, providers de comunicação e critérios de aceite.

### P2 — importante

- UAT Customer Success, BI, metas e relatórios.
- E2E do frontend, mobile básico e testes de paginação em telas principais.

### P3 — evolução

- OAuth/API de terceiros.
- Integrações Google/Outlook.
- Melhorias avançadas de automação e observabilidade.

## Dependências do roadmap

```text
Segurança e tenant
  → migrations e ambientes
  → fluxos comercial/cliente
  → suporte/OS/estoque
  → financeiro e pagamentos
  → SaaS e integrações externas
  → BI, Customer Success e evolução
```

## Critério de release

Uma versão só pode ser liberada quando não houver P0 aberto, os fluxos críticos estiverem aprovados no UAT, migrations fresh/upgrade passarem, backup e restauração forem evidenciados, permissões/tenant forem validados, build passar, providers estiverem configurados e rollback estiver documentado e testado.
