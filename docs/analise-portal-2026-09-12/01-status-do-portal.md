# MS Tecnologia — diagnóstico do portal

**Data:** 12/09/2026. **Finalidade:** descrever o sistema existente e orientar a revisão das regras de negócio do portal. **Situação:** base funcional ampla em desenvolvimento, com módulos em diferentes estágios; não equivale a um produto integralmente homologado.

## 1. Conclusão para decisão

O portal já tem autenticação funcional, áreas por perfil, cadastros, atendimento, financeiro e uma estrutura extensa de banco. A próxima etapa deve consolidar os processos e corrigir as diferenças entre permissões, telas e API. Não há evidência suficiente para atribuir um percentual de conclusão ou declarar todos os módulos prontos.

O site institucional é considerado concluído por orientação do responsável pelo projeto. Esta análise trata apenas das interfaces que ele mantém com o portal, sem reabrir o projeto visual do site.

Principais pontos para a nova descrição:

- O núcleo de clientes, projetos, contratos, chamados e faturas existe no código e no banco.
- Muitos módulos adicionais são listagens e formulários básicos, sem o processo completo de aprovação, execução e encerramento.
- RH, Comercial, Customer Success e Compliance têm áreas próprias, mas há inconsistências nas permissões efetivas.
- A estrutura SaaS existe, porém o isolamento entre empresas e a aplicação de limites de plano não estão conectados de forma geral às rotas.
- PDFs, WhatsApp, lembretes, automações e backup de arquivos precisam ser descritos como parciais, conforme detalhado abaixo.

## 2. Evidências e limites da análise

Foram examinados o código local, as rotas registradas pelo Laravel, o roteador Vue, componentes e serviços compartilhados, controllers e validações dos fluxos principais, serviços de negócio, migrations, testes e metadados do MySQL local.

Também foram executados:

| Verificação | Resultado | Alcance |
|---|---|---|
| Testes existentes do backend | 17 passaram; 51 assertions | SQLite em memória; autenticação, segurança/privacidade básica, cadastro SaaS público, redirecionamento WhatsApp e exemplos |
| Frontend `lint:check` | Passou | Formatação e análise estática; formatação verificou 202 arquivos |
| Frontend `build` | Passou | Geração SPA em `frontend/quasar/dist/spa`; não houve publicação |
| Registro de rotas | 319 entradas de API | Métodos combinados, como GET/HEAD e PUT/PATCH, contam como uma entrada |
| Correspondência rota/método PHP | 3 ações inexistentes encontradas na análise inicial; 0 após a Etapa 01 | DELETE de artigos de conhecimento, propostas e pipeline foi removido do contrato de rotas |
| Migrations | 17 arquivos e 17 aplicadas; nenhuma pendente por nome | Não certifica equivalência de cada coluna com uma instalação reconstruída do zero |
| Navegador local | Login e seis telas administrativas abriram sem erros HTTP da API nem exceções JavaScript capturadas | Dashboard, clientes, orçamentos, funcionários, usuários e configurações |

O teste de navegador registrou três requisições canceladas durante troca de página (`net::ERR_ABORTED`, dashboard/notificações); não foram respostas HTTP de erro. A sessão de teste foi encerrada. Evidência: [verificacao-navegador.json](verificacao-navegador.json).

Não foram homologadas todas as 174 rotas do frontend, operações de escrita em todos os módulos, concorrência, entrega real de mensagens, restauração de backup, isolamento com múltiplas empresas nem ambiente de produção. A aprovação dos testes existentes não comprova essas propriedades. O diagnóstico não mede cobertura de linhas.

A inspeção de banco exportou apenas estrutura, contagens, perfis agregados e configuração operacional sem segredos. Não inclui registros pessoais, hashes de senha nem tokens. Login/logout de verificação gera os registros normais de sessão e auditoria. Não foram executadas migrations ou seeders, nem alteradas regras de negócio nesta análise.

## 3. Arquitetura e ambiente atual

```text
MS-TECNOLOGIA/
├── public-site/          Site institucional e integração dos formulários
├── frontend/quasar/     Portal Vue / Quasar / PrimeVue
├── backend/laravel/     API, regras, autenticação e persistência
├── docs/                Documentação técnica e de uso
├── config/              Configurações auxiliares
├── scripts/             Scripts auxiliares
├── deploy_backups/      Artefatos locais de implantação
└── package.json         Comandos de desenvolvimento
```

| Camada | Situação observada |
|---|---|
| Backend | PHP instalado 8.5.4; Laravel instalado 13.16.1; dependência declarada Laravel `^13.8`, PHP `^8.3`; Sanctum `^4.3` |
| Código backend | 85 arquivos de controllers API, incluindo bases; 86 models; 30 Form Requests; 23 serviços |
| Frontend | Vue 3, Quasar instalado 2.20.1, PrimeVue, Vue Router; build com Vite 8.0.16 e `@quasar/app-vite` 3.0.0-rc.3 |
| Código frontend | 145 componentes de página; 174 rotas finais incluindo redirecionamentos e erros; 92 páginas utilizam `ListPage` |
| Banco | MySQL 8.4.11; banco `ms_tecnologia`; 95 tabelas, 970 colunas e 148 vínculos de coluna por FK |
| API local | `http://127.0.0.1:8000/api` |
| Portal local | `http://localhost:9000` |
| Configuração local | `APP_ENV=local`, debug ligado, mailer `log`, fila `database`, expiração global de tokens Sanctum nula |

O frontend usa `fetch` centralizado em `src/services/api.js`. A URL padrão é `http://127.0.0.1:8000/api`. Token e dados básicos de usuário são guardados em `localStorage`. O roteador verifica presença de token e perfil; a autorização de dados depende da API.

O erro anterior “Failed to fetch” estava associado à ausência do servidor API na porta 8000. Os servidores foram iniciados e o login foi validado. Eles são processos de desenvolvimento; sua disponibilidade depende de permanecerem em execução.

O histórico Git local mostra a reorganização do site ainda não consolidada: arquivos antigos removidos e diretórios atuais do portal não rastreados. Isso não indica que o código não funciona, mas pede organização do versionamento antes de uma próxima entrega. Nenhuma dessas alterações preexistentes foi descartada.

## 4. Perfis e áreas do frontend

Os perfis são strings em `users.role`; não existe uma tabela de perfis principal. Há tabelas complementares de permissões.

| Perfil | Rotas finais da área | Finalidade visível | Observações |
|---|---:|---|---|
| `super_admin` | 8 | Operação global SaaS, planos, assinaturas, pagamentos e cadastros de empresas | Não há usuário desse perfil entre os 10 usuários locais; não herda automaticamente `admin` no middleware de papel |
| `admin` | 60 | Gestão geral do portal | Maior cobertura de telas e ações |
| `cliente` | 21 | Autoatendimento, serviços, chamados, faturas, contratos, documentos, privacidade | Alguns recursos não aplicam corretamente o escopo do próprio cliente |
| `suporte` | 11 | Chamados, fila, SLA, agenda, OS, equipamentos e conhecimento | Fila e produtividade precisam de validação do ciclo completo |
| `financeiro` | 16 | Recebíveis, faturas, pagamentos, recorrência, despesas, metas, comissões e indicadores | Tela de contas a pagar ainda é uma reserva; existe módulo separado de despesas |
| `funcionario` | 16 | Tarefas, projetos, chamados atribuídos, ponto, férias, benefícios, folha e agenda | Há listagens genéricas sem restrição automática ao próprio funcionário |
| `rh` | 10 | Gestão de pessoal e rotinas de RH | Várias operações barradas em controllers que não incluem `rh` |
| `comercial` | 6 | Leads, pipeline, orçamentos, propostas e clientes | Ações de escrita frequentemente ainda limitadas a `admin` |
| `customer_success` | 6 | Acompanhamento de clientes, projetos, chamados, contratos e documentos | Dashboard com conteúdo estático e reutilização de páginas administrativas |
| `compliance` | 5 | Privacidade, consentimentos, auditoria e segurança | Dashboard estático; listagem de privacidade restringe esse perfil ao próprio usuário |

Existem ainda sete páginas de detalhes compartilhados, perfil global, login, redirecionamentos e páginas de erro/manutenção. O inventário exato está em [05-telas-frontend.md](05-telas-frontend.md).

## 5. Status funcional por módulo

**Legenda:** “implementado” significa encontrado no código; “validado” menciona a verificação efetivamente realizada. “Parcial” indica ausência ou limitação concreta. Todos os módulos ainda precisam de homologação das regras escolhidas pelo negócio.

| Módulo | Backend e banco | Frontend | Status e principal pendência |
|---|---|---|---|
| Login, perfil e sessões | Login/logout, hash de senha, bloqueio por tentativas, consulta de perfil e revogação de sessões | Login, perfil, menus por papel e telas de sessões | Login validado; recuperação não envia instruções por e-mail; política avançada de senha não integrada |
| Usuários e permissões | CRUD, bloqueio/desbloqueio, permissões diretas e por papel | Gestão administrativa e tela de permissões | Parcial: permissões granulares cadastradas não governam a API de forma geral |
| Clientes e relacionamento | Cadastro PF/PJ por campos, vínculo com usuário, atividades e notas | Listagem e detalhes; área de dados do cliente | Base implementada; revisar vínculo, duplicidade e poderes de edição do cliente |
| Leads e pipeline | Cadastro, etapas, conversão em cliente, criação de proposta | Páginas administrativas reutilizadas no Comercial | Parcial: conversão pode repetir e Comercial encontra bloqueios internos |
| Orçamentos | Cabeçalho, itens, cálculo, envio de notificação, aprovação/rejeição e aceite | Lista/CRUD; detalhe do orçamento do cliente é apenas um aviso | Fluxo do cliente incompleto; definir versão, validade e efeitos da aprovação |
| Propostas | Cadastro, aprovação/rejeição, arquivo e envio por e-mail | Lista e detalhe | Não há conversão automática geral em contrato; rota DELETE sem implementação |
| Contratos | Cadastro, cancelamento, renovação manual sobre o mesmo registro, vencimento e aceite | Admin, cliente, Financeiro e CS | Base implementada; renovação automática e versionamento não concluídos |
| Projetos e serviços | Cadastro, cliente, responsável, valores e datas | Gestão e visualização por cliente/funcionário | Base implementada; separar projeto pontual, contrato e serviço recorrente |
| Chamados e SLA | Mensagens, anexos, responsável, histórico de status, prazo de resposta/resolução | Gestão, detalhes e chamados do cliente | Módulo desenvolvido; mensagens internas não são filtradas no retorno do detalhe ao cliente |
| Fila de suporte | Listar, iniciar e finalizar registros de fila | Tela de fila | Não foi encontrada criação automática de entrada de fila ao abrir chamado |
| Base de conhecimento | Artigos e vínculo com chamados | Telas de conhecimento | Parcial: DELETE registrado sem método `destroy` |
| Agenda | Agendamentos por cliente/funcionário e estados de atendimento | Agendas por perfil | Cadastro implementado; conflito de horário e regras de remarcação não homologados |
| Ordens de serviço | Criar, iniciar, concluir, laudo, vínculo com chamado/equipamento e consumo de material | Telas por perfil | Consumo de estoque transacional; fluxo técnico/aceite/faturamento requer definição |
| Equipamentos e estoque | Equipamentos, histórico de manutenção, itens e movimentos | Listagens operacionais | Base implementada; nenhuma OS/equipamento/item/movimento na fotografia local |
| Faturas e pagamentos | Emissão, baixa, cancelamento, pagamentos e histórico financeiro | Faturas, recebíveis, pagamentos e detalhe | Precisa corrigir baixa repetida e tratamento de pagamento parcial |
| Serviços recorrentes | Geração por vencimento com referência mensal e avanço da próxima data | Administração financeira e consulta do cliente | Serviço implementado; agendamento atual só escreve log |
| Despesas, caixa e comissões | Cadastros, baixa de despesa, cálculo/aprovação/pagamento de comissão | Páginas próprias | Não há cadeia financeira integrada demonstrada; contas a pagar é tela reservada |
| DRE, BI, metas e produtividade | Agregações e metas | Painéis e listagens | Indicadores simplificados; DRE sem recorte de período no serviço e sem regime contábil definido |
| Funcionários e tarefas | Cadastro, responsável, tarefas, comentários e anexos | Administração e autoatendimento | Base implementada; revisar autorização de comentários/anexos por tarefa |
| Ponto e jornadas | Registro de entrada/intervalo/saída; cadastro de jornada | Telas de ponto/jornadas | Registro básico; não há apuração completa demonstrada nem validação de sequência no serviço |
| Férias e benefícios | Cadastros; aprovar/rejeitar férias | RH, admin e funcionário | Parcial: autorização inconsistente, escopo genérico e ausência de cálculo de saldo de férias |
| Folha | Salário + benefícios + extras − descontos; aprovar/pagar | Listagens de folha | Cálculo simplificado; não há motor completo de folha ou integração financeira demonstrados |
| Entrada/saída de funcionários | Registros de onboarding/offboarding e serviços que mudam status | Telas de cadastro | Não representa execução completa de checklist ou revogação automática de acessos |
| Documentos e modelos | Upload, metadados, visibilidade, download, templates e geração | Documentos, modelos e “Meus PDFs” | “PDF” gera HTML; “Meus PDFs” usa a listagem de documentos comuns |
| Notificações e comunicados | Notificações persistidas, leitura/revogação e comunicados | Sino/avisos e páginas por área | Base implementada; não comprova entrega por e-mail ou WhatsApp |
| E-mail, WhatsApp e lembretes | Logs e serviços de preparação/envio | Páginas de mensagens e logs | E-mail local usa log; WhatsApp sem envio real pelo serviço; lembretes apenas pendentes |
| Automações | Cadastro de gatilho/condições/ações; serviço registra execução | Regras e logs | Inicial: serviço não avalia condições nem executa ações; sem chamada de disparo encontrada no app |
| Privacidade e auditoria | Solicitações, consentimentos, exportação, eventos e auditoria | Cliente e Compliance/Admin | Base técnica; concluir solicitação de exclusão não executa exclusão automaticamente |
| Backup e manutenção | Dump de banco, manifesto de arquivos, logs e ações manuais | Backups e manutenção | Backup `files` não contém arquivos; `full` segue caminho de banco; restauração não testada |
| SaaS | Empresas, planos, assinaturas, checkout manual e ativação | Área superadmin | Inicial: sem isolamento geral e sem confirmação por gateway; fluxo de ativação precisa impedir repetição |

## 6. Frontend: o que aproveitar e o que completar

### Base aproveitável

Layout, navegação por perfil, Quasar/PrimeVue, serviços HTTP, tratamento de erros de validação, componentes de tabela/dialog/badge e páginas especializadas de detalhes já existem. O build funciona.

### Limitações concretas

1. `ListPage` é usado em 92 das 145 páginas. Ele carrega `loader()` uma vez e guarda `response.data.data`; não utiliza total, próxima página ou paginação do backend. A tabela pagina e filtra apenas os registros recebidos — normalmente os primeiros 20. Uma base com mais registros pode aparentar estar completa quando não está.
2. A exportação no `BaseDataTable` está desabilitada. Há exportadores próprios na API/páginas de relatórios; não confundir isso com exportação funcional em toda tabela.
3. Formulários como o de orçamentos solicitam “ID do cliente” e “ID do lead”. Precisam de seleção por nome/documento e busca, para uso normal pela equipe.
4. O detalhe de orçamento do cliente não carrega dados nem oferece os botões de aprovação/rejeição; mostra um aviso de preparação.
5. Contas a pagar tem apenas título e descrição. Despesas é um recurso distinto existente, que pode ser integrado após decisão de negócio.
6. Dashboards Comercial, Customer Success e Compliance usam cartões estáticos; não devem ser vendidos como indicadores calculados.
7. Reutilizar páginas administrativas não adapta automaticamente seus botões às permissões do perfil. Há telas que mostram ações que a API rejeita.
8. A página de manutenção se declara preparada para avisos futuros. A presença da rota não comprova bloqueio global de manutenção.

Fontes principais: `frontend/quasar/src/components/ListPage.vue`, `components/prime/BaseDataTable.vue`, `services/api.js`, `router/index.js`, `pages/admin/QuotesPage.vue`, `pages/cliente/MeuOrcamentoDetalhePage.vue`, `pages/financeiro/ContasPagarPage.vue` e dashboards dos novos perfis.

## 7. Backend: pendências prioritárias com evidência

### P0 — acesso e separação de dados

| Achado | Evidência local | Implicação para o portal |
|---|---|---|
| Isolamento entre empresas não conectado globalmente | `bootstrap/app.php` registra `tenant`, `tenant.active`, `feature`, mas `routes/api.php` não aplica esses aliases; consultas de domínio não têm escopo global de tenant | Não considerar o sistema pronto para receber várias empresas isoladas |
| Permissões granulares sem aplicação geral | `PermissionService` e `CheckPermission` existem, mas não há `permission:` nas rotas | Cadastro de permissão não equivale a controle efetivo das funcionalidades |
| CRUD genérico não restringe ao dono do registro | `CrudApiController::index/show/store/update`; subclasses de folha, benefícios, férias, mensagens e avaliações | Perfil autorizado pode consultar/manipular dados além dos próprios vínculos, conforme as ações habilitadas |
| Mensagem interna carregada para cliente | `SupportTicketController::show` carrega `messages.user` e anexos sem filtrar `is_internal`; relação do model também não filtra | Confidencialidade das notas internas precisa ser corrigida na resposta da API |
| Ponto aceita `employee_id` informado | `TimeEntryController::store` valida existência, sem conferir vínculo com o funcionário autenticado | Um funcionário pode indicar cadastro de outro na gravação; a listagem possui filtro próprio, mas isso não protege a escrita |
| Anexos/documentos em disco público | Uploads usam `Storage::disk('public')`; configuração de publicação real não foi auditada | Proteger arquivos restritos também no armazenamento/servidor; autorização do endpoint não garante proteção de uma URL estática |

Esses achados são fundamentados no código, sem realizar exploração sobre dados de outros usuários durante esta análise.

### P1 — fluxo e consistência

- **Perfis em conflito:** rota de orçamento permite Comercial, mas `QuoteRequest::authorize` e `QuoteController::send` exigem admin. `ClientRequest` não inclui Comercial/CS; `EmployeeRequest` não inclui RH. `TimeEntryController`, `PayrollController`, `VacationController` e outros controllers de RH mantêm listas antigas. `PrivacyRequestController::index/export` não trata Compliance como operador global.
- **Superadmin sem herança:** `EnsureUserHasRole` exige papel literal. O privilégio especial de `PermissionService` não corrige rotas que só aceitam `admin`.
- **Baixa financeira repetível:** `InvoiceController::markAsPaid` cria um pagamento integral toda vez, sem bloquear fatura já paga e sem transação envolvendo todos os passos. `PaymentController::store` marca como paga qualquer fatura ligada a pagamento confirmado, sem comparar soma recebida/saldo nem garantir no Request a correspondência cliente/fatura.
- **Mudanças de estado pouco controladas:** aprovação/rejeição de orçamento e proposta não verificam de forma completa estado anterior/validade; renovação altera contrato existente; iniciar/finalizar OS não exige uma sequência completa de estados. Definir a máquina de estados antes de consolidar esses fluxos.
- **Rotas inválidas (corrigido nesta etapa):** os recursos `knowledge-base-articles`, `proposals` e `client-pipeline` inicialmente registravam DELETE sem `destroy`; as rotas foram removidas e há teste de contrato cobrindo esse caso.
- **Listagens com efeitos colaterais:** listar faturas marca vencidas; listar contratos marca expirados; listar/detalhar chamados recalcula SLA. Isso torna a atualização dependente de consultas, enquanto os agendamentos correspondentes só geram logs.
- **Recuperação de senha incompleta:** `forgotPassword` gera token de 60 minutos e o registra/retorna em ambiente local, mas não chama envio de instruções. `PasswordPolicyService` não aparece consumido pelos fluxos; os Requests verificados usam comprimento mínimo e confirmação.
- **Sessões:** expiração global Sanctum nula no ambiente local; `last_activity_at` é gravado no registro da sessão, sem atualização contínua encontrada no serviço. É necessário definir timeout e alcance da revogação/bloqueio.

### P1/P2 — recursos ainda iniciais

- `PdfService`: salva arquivo `.html`, sem renderização binária PDF.
- `WhatsappService::markPrepared`: marca `sent` com `prepared_for_external_provider`; isso não prova transmissão ao destinatário.
- `ReminderService`: cria registros pendentes; não faz entrega.
- `AutomationEngineService`: registra sucesso sem executar condições e ações de negócio.
- `routes/console.php`: tarefas de vencimento, lembretes, recorrência, contratos e SLA são chamadas a `logger()`. Só cadastrar o cron não completará esses processos.
- `BackupController`: `files` gera JSON com nomes dos arquivos; `full` não reúne banco e arquivos. Não foi feito teste de restauração.
- `PayrollCalculationService`: cálculo aritmético simples; `VacationService` apenas aprova; `TimeTrackingService` apenas cria registro.
- `DreService`: soma faturas `paid/pending`, caixa `expense` e despesas `paid/pending`; descontos fixos em zero e sem período. É um indicador inicial, não uma apuração contábil concluída.
- `TenantRegistrationController`: checkout e confirmação manuais; `TenantActivationService` cria empresa, administrador e assinatura. Repetição, expiração, rejeição anterior e vínculo com cobrança real precisam de proteção explícita.

## 8. Banco: visão de negócio

Há **49 tabelas com registros e 46 vazias** na fotografia. Existem 10 usuários, 2 clientes, 1 funcionário, 5 chamados, 4 faturas, 1 pagamento, 3 contratos, 2 projetos/serviços, 2 serviços recorrentes, 2 leads, 2 orçamentos, 1 proposta e 1 item de orçamento. Há 1 empresa e 2 planos, mas nenhuma assinatura ou checkout.

Isso caracteriza uma base pequena de desenvolvimento/demonstração, compatível com os usuários de teste existentes; não demonstra operação real de todos os módulos. Dados vazios não significam ausência de implementação.

### Agrupamento completo das tabelas

| Domínio | Tabelas |
|---|---|
| Identidade, acesso e segurança | `users`, `personal_access_tokens`, `sessions`, `user_sessions`, `password_reset_tokens`, `login_attempts`, `permissions`, `role_permissions`, `user_permissions`, `security_events`, `audit_logs` |
| CRM e comercial | `clients`, `client_activities`, `internal_notes`, `leads`, `client_pipeline`, `quotes`, `quote_items`, `proposals`, `digital_acceptances` |
| Serviços, contratos e atendimento | `services_projects`, `contracts`, `support_tickets`, `support_ticket_messages`, `support_ticket_attachments`, `support_ticket_status_histories`, `support_slas`, `support_queues`, `knowledge_base_articles`, `knowledge_article_support_ticket`, `public_support_requests`, `service_ratings` |
| Operação técnica | `appointments`, `service_orders`, `service_order_items`, `client_equipments`, `equipment_maintenance_histories`, `stock_items`, `stock_movements` |
| Financeiro | `invoices`, `payments`, `financial_histories`, `recurring_services`, `financial_categories`, `cost_centers`, `payment_methods`, `cash_flows`, `expenses`, `commissions`, `goals` |
| Pessoas e RH | `employees`, `employee_tasks`, `employee_task_comments`, `employee_task_attachments`, `time_entries`, `work_shifts`, `vacations`, `employee_benefits`, `payrolls`, `employee_onboardings`, `employee_offboardings`, `employee_documents`, `job_applications` |
| Documentos | `documents`, `document_templates`, `generated_documents` |
| Comunicação e automação | `notifications`, `announcements`, `client_messages`, `email_logs`, `whatsapp_messages`, `whatsapp_clicks`, `reminder_logs`, `automation_rules`, `automation_logs` |
| Privacidade | `privacy_requests`, `user_consents` |
| SaaS | `tenants`, `plans`, `subscriptions`, `saas_payments`, `tenant_registrations`, `checkout_sessions`, `global_settings` |
| Configuração e infraestrutura | `system_settings`, `maintenance_settings`, `system_updates`, `backup_logs`, `help_articles`, `migrations`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` |

### Relações centrais

```mermaid
erDiagram
    users ||--o{ clients : user_id
    users ||--o{ employees : user_id
    clients ||--o{ services_projects : client_id
    clients ||--o{ contracts : client_id
    clients ||--o{ support_tickets : client_id
    clients ||--o{ quotes : client_id
    quotes ||--o{ quote_items : quote_id
    clients ||--o{ invoices : client_id
    invoices ||--o{ payments : invoice_id
    recurring_services ||--o{ invoices : recurring_service_id
    support_tickets ||--o{ support_ticket_messages : ticket_id
    support_tickets ||--o{ service_orders : ticket_id
    employees ||--o{ service_orders : employee_id
    client_equipments ||--o{ service_orders : equipment_id
    service_orders ||--o{ service_order_items : service_order_id
    stock_items ||--o{ service_order_items : stock_item_id
    employees ||--o{ employee_tasks : employee_id
    employees ||--o{ payrolls : employee_id
    tenants ||--o{ subscriptions : tenant_id
    plans ||--o{ subscriptions : plan_id
```

O diagrama resume relações lógicas e não representa todas as opcionalidades. Vários vínculos aceitam nulo. A definição física exata e as ações de exclusão constam do dicionário.

### Decisões de modelagem pendentes

- `users.email` tem unicidade global. Se futuramente a mesma pessoa puder ter acesso independente a várias empresas, decidir entre conta global com participações ou login separado por empresa.
- `clients.user_id` e `employees.user_id` não têm unicidade física. Hoje o modelo permite múltiplos cadastros para o mesmo login; decidir se isso é intencional.
- Apenas 18 tabelas têm `tenant_id`, sem cobertura uniforme dos domínios. Adicionar coluna isoladamente não resolve isolamento nem vinculação na escrita.
- `services_projects` é o nome real da tabela, apesar de model `ServiceProject` e endpoint `service-projects`.
- Os principais estados são `varchar`, com enumerações nos Requests; tabelas genéricas nem sempre têm validação específica equivalente.
- Relações como `related_type/related_id` são polimórficas/lógicas, sem FK física para cada tipo.
- As FKs têm regras distintas de exclusão e nulificação. Decidir política de inativação e retenção antes de permitir exclusões em cascata.
- Há estruturas pouco usadas, como ajuda, manutenção, atualizações e automações. Não confundir tabela criada com módulo funcional.

O [dicionário completo](03-dicionario-banco.md) lista todas as tabelas, colunas, tipos, nulabilidade, padrões, índices, contagens e FKs. [schema-banco.json](schema-banco.json) permite reaproveitar os metadados.

## 9. Fronteira com o site concluído

O backend expõe entrada pública de contato, solicitação de orçamento, suporte público, candidatura e cadastro SaaS. O JavaScript do site usa `MS_API_BASE_URL` ou `/api` na origem atual. Há também o formulário PHP histórico e sua possibilidade de guardar leads em arquivo.

Para o portal, a regra a definir é qual entrada será a fonte oficial de cada atendimento e como evitar recebimentos desconectados: contato/orçamento alimenta comercial; suporte público é triado antes de virar chamado; candidatura vai para análise; cadastro SaaS só pertence ao fluxo de empresas se essa estratégia for mantida. Essa verificação não exige reformular o site principal.

## 10. Ordem sugerida de trabalho

1. **Fechar escopo:** portal da própria MS ou plataforma para várias empresas; módulos obrigatórios da primeira entrega; perfis e responsabilidades.
2. **Consolidar acesso:** propriedade dos registros, notas internas, arquivos, matriz de papéis, permissões e comportamento de superadmin.
3. **Concluir o ciclo comercial:** lead → cliente → orçamento/proposta → aprovação → contrato/serviço, com estados e efeitos definidos.
4. **Concluir atendimento:** chamado → triagem/SLA → OS → materiais/laudo → encerramento → avaliação.
5. **Consolidar financeiro:** fatura, pagamento parcial/integral, saldo, cancelamento, estorno e recorrência sem duplicação.
6. **Transformar telas básicas em telas de operação:** paginação real, seletores, ações por papel, detalhes e estados vazios/erro.
7. **Executar integrações reais:** documentos PDF, e-mail, lembretes, WhatsApp se escolhido, agendamentos e backup restaurável.
8. **Homologar RH, indicadores e SaaS conforme escopo:** não tratar esses domínios como concluídos apenas pela existência de cadastros.

A redação proposta e a matriz editável de regras estão em [02-descricao-e-regras-de-negocio.md](02-descricao-e-regras-de-negocio.md).
