# Inventário de telas e rotas do portal

Extraído do roteador em 12/09/2026. Rotas não equivalem a funcionalidades homologadas; o mesmo componente pode atender vários perfis.

| Rota | Perfis na rota | Componente | Integração declarada na tela |
|---|---|---|---|
| `/` | Público | Redireciona: /login |  |
| `/login` | Público | `@/pages/LoginPage.vue` | Usa serviços de API; fluxo específico |
| `/dashboard` | Autenticado | `@/pages/DashboardPage.vue` | Usa serviços de API; fluxo específico |
| `/perfil` | Autenticado | `@/pages/ProfilePage.vue` | Usa serviços de API; fluxo específico |
| `/403` | Autenticado | `@/pages/ErrorForbidden.vue` | Consultar componente e componentes filhos |
| `/erro` | Autenticado | `@/pages/ErrorGeneric.vue` | Consultar componente e componentes filhos |
| `/manutencao` | Público | `@/pages/MaintenancePage.vue` | Consultar componente e componentes filhos |
| `/superadmin/dashboard` | super_admin | `@/pages/superadmin/SuperAdminDashboard.vue` | Consultar componente e componentes filhos |
| `/superadmin/tenants` | super_admin | `@/pages/superadmin/TenantsPage.vue` | Consultar componente e componentes filhos |
| `/superadmin/cadastros` | super_admin | `@/pages/superadmin/TenantRegistrationsPage.vue` | loader: listTenantRegistrations |
| `/superadmin/planos` | super_admin | `@/pages/superadmin/PlansPage.vue` | loader: listPlans; create-action: createPlan; update-action: updatePlan |
| `/superadmin/assinaturas` | super_admin | `@/pages/superadmin/SubscriptionsPage.vue` | loader: listSubscriptions |
| `/superadmin/pagamentos` | super_admin | `@/pages/superadmin/SaasPaymentsPage.vue` | loader: listSaasPayments |
| `/superadmin/logs` | super_admin | `@/pages/superadmin/GlobalLogsPage.vue` | Consultar componente e componentes filhos |
| `/superadmin/configuracoes` | super_admin | `@/pages/superadmin/GlobalSettingsPage.vue` | loader: listGlobalSettings; create-action: saveGlobalSetting |
| `/admin/dashboard` | admin | `@/pages/admin/AdminDashboard.vue` | Consultar componente e componentes filhos |
| `/admin/clientes` | admin | `@/pages/admin/ClientsPage.vue` | loader: listClients; create-action: createClient; update-action: updateClient; remove-action: deleteClient |
| `/admin/leads` | admin | `@/pages/admin/LeadsPage.vue` | loader: listLeads; create-action: createLead; update-action: updateLead |
| `/admin/orcamentos` | admin | `@/pages/admin/QuotesPage.vue` | loader: listQuotes; create-action: createQuote; update-action: updateQuote |
| `/admin/orcamentos/:id` | admin | `@/pages/admin/QuoteDetailPage.vue` | Consultar componente e componentes filhos |
| `/admin/projetos` | admin | `@/pages/admin/ServiceProjectsPage.vue` | loader: listServiceProjects; create-action: createServiceProject; update-action: updateServiceProject; remove-action: deleteServiceProject |
| `/admin/propostas` | admin | `@/pages/admin/ProposalsPage.vue` | loader: listProposals; create-action: createProposal; update-action: updateProposal |
| `/admin/pipeline` | admin | `@/pages/admin/ClientPipelinePage.vue` | loader: listClientPipeline; create-action: createClientPipeline; update-action: updateClientPipeline |
| `/admin/contratos` | admin | `@/pages/admin/ContractsPage.vue` | loader: listContracts; create-action: createContract; update-action: updateContract; remove-action: deleteContract |
| `/admin/documentos` | admin | `@/pages/admin/DocumentsPage.vue` | loader: listDocuments; create-action: createDocument; remove-action: deleteDocument |
| `/admin/modelos-documentos` | admin | `@/pages/admin/DocumentTemplatesPage.vue` | loader: listDocumentTemplates; create-action: createDocumentTemplate; update-action: updateDocumentTemplate; remove-action: deleteDocumentTemplate |
| `/admin/emails` | admin | `@/pages/admin/EmailLogsPage.vue` | loader: listEmailLogs |
| `/admin/lembretes` | admin | `@/pages/admin/ReminderLogsPage.vue` | loader: listReminderLogs |
| `/admin/mensagens-clientes` | admin | `@/pages/admin/ClientMessagesPage.vue` | loader: listClientMessages; create-action: createClientMessage; update-action: updateClientMessage |
| `/admin/whatsapp` | admin | `@/pages/admin/WhatsappMessagesPage.vue` | loader: listWhatsappMessages; create-action: sendWhatsappMessage |
| `/admin/agenda` | admin | `@/pages/admin/AppointmentsPage.vue` | loader: listAppointments; create-action: createAppointment; update-action: updateAppointment; remove-action: deleteAppointment |
| `/admin/ordens-servico` | admin | `@/pages/admin/ServiceOrdersPage.vue` | loader: listServiceOrders; create-action: createServiceOrder; update-action: updateServiceOrder |
| `/admin/equipamentos` | admin | `@/pages/admin/ClientEquipmentsPage.vue` | loader: listClientEquipments; create-action: createClientEquipment; update-action: updateClientEquipment; remove-action: deleteClientEquipment |
| `/admin/estoque` | admin | `@/pages/admin/StockItemsPage.vue` | loader: listStockItems; create-action: createStockItem; update-action: updateStockItem; remove-action: deleteStockItem |
| `/admin/estoque-movimentos` | admin | `@/pages/admin/StockMovementsPage.vue` | loader: listStockMovements; create-action: createStockMovement |
| `/admin/funcionarios` | admin | `@/pages/admin/EmployeesPage.vue` | loader: listEmployees; create-action: createEmployee; update-action: updateEmployee; remove-action: deleteEmployee |
| `/admin/suporte` | admin | `@/pages/suporte/ChamadosPage.vue` | loader: listSupportTickets; create-action: createSupportTicket; update-action: updateSupportTicket |
| `/admin/fila-atendimento` | admin | `@/pages/admin/SupportQueuePage.vue` | loader: listSupportQueue |
| `/admin/automacoes` | admin | `@/pages/admin/AutomationRulesPage.vue` | loader: listAutomationRules; create-action: createAutomationRule; update-action: updateAutomationRule; remove-action: deleteAutomationRule |
| `/admin/automacoes-logs` | admin | `@/pages/admin/AutomationLogsPage.vue` | loader: listAutomationLogs |
| `/admin/produtividade` | admin | `@/pages/admin/ProductivityDashboardPage.vue` | loader: productivityDashboard |
| `/admin/avaliacoes` | admin | `@/pages/admin/ServiceRatingsPage.vue` | loader: listServiceRatings |
| `/admin/solicitacoes-suporte` | admin | `@/pages/admin/PublicSupportRequestsPage.vue` | loader: listPublicSupportRequests; update-action: updatePublicSupportRequest |
| `/admin/candidaturas` | admin | `@/pages/admin/JobApplicationsPage.vue` | loader: listJobApplications; update-action: updateJobApplication |
| `/admin/financeiro` | admin | `@/pages/financeiro/FaturasPage.vue` | loader: listInvoices; create-action: createInvoice; update-action: updateInvoice; remove-action: cancelInvoice |
| `/admin/fluxo-caixa` | admin | `@/pages/financeiro/CashFlowPage.vue` | loader: listCashFlows; create-action: createCashFlow; update-action: updateCashFlow |
| `/admin/despesas` | admin | `@/pages/financeiro/ExpensesPage.vue` | loader: listExpenses; create-action: createExpense; update-action: updateExpense |
| `/admin/comissoes` | admin | `@/pages/admin/CommissionsPage.vue` | Consultar componente e componentes filhos |
| `/admin/metas` | admin | `@/pages/admin/GoalsPage.vue` | Consultar componente e componentes filhos |
| `/admin/bi` | admin | `@/pages/admin/BusinessIntelligencePage.vue` | loader: businessIntelligence |
| `/admin/rh` | admin | `@/pages/admin/HrDashboardPage.vue` | loader: hrDashboard |
| `/admin/ponto` | admin | `@/pages/admin/TimeEntriesPage.vue` | loader: listTimeEntries |
| `/admin/jornadas` | admin | `@/pages/admin/WorkShiftsPage.vue` | loader: listWorkShifts; create-action: createWorkShift; update-action: updateWorkShift |
| `/admin/ferias` | admin | `@/pages/admin/VacationsPage.vue` | loader: listVacations; create-action: createVacation; update-action: updateVacation |
| `/admin/beneficios` | admin | `@/pages/admin/EmployeeBenefitsPage.vue` | loader: listEmployeeBenefits; create-action: createEmployeeBenefit; update-action: updateEmployeeBenefit |
| `/admin/folhas` | admin | `@/pages/admin/PayrollsPage.vue` | loader: listPayrolls; create-action: createPayroll; update-action: updatePayroll |
| `/admin/onboarding` | admin | `@/pages/admin/EmployeeOnboardingsPage.vue` | loader: listEmployeeOnboardings; create-action: createEmployeeOnboarding |
| `/admin/offboarding` | admin | `@/pages/admin/EmployeeOffboardingsPage.vue` | loader: listEmployeeOffboardings; create-action: createEmployeeOffboarding |
| `/admin/documentos-funcionarios` | admin | `@/pages/admin/EmployeeDocumentsPage.vue` | loader: listEmployeeDocuments; create-action: createEmployeeDocument |
| `/admin/usuarios` | admin | `@/pages/admin/UsersPage.vue` | loader: listUsers; create-action: createUser; update-action: updateUser; remove-action: deleteUser |
| `/admin/comunicados` | admin | `@/pages/admin/AnnouncementsPage.vue` | loader: listAnnouncements; create-action: createAnnouncement; update-action: updateAnnouncement; remove-action: deleteAnnouncement |
| `/admin/auditoria` | admin | `@/pages/admin/AuditLogsPage.vue` | loader: listAuditLogs |
| `/admin/seguranca` | admin | `@/pages/admin/SecurityEventsPage.vue` | loader: listSecurityEvents |
| `/admin/permissoes` | admin | `@/pages/admin/PermissionsPage.vue` | loader: loadPermissions; create-action: createPermission; update-action: updatePermission |
| `/admin/sessoes` | admin | `@/pages/admin/UserSessionsPage.vue` | loader: listUserSessions; remove-action: revokeUserSession |
| `/admin/privacidade` | admin | `@/pages/admin/PrivacyRequestsPage.vue` | loader: listPrivacyRequests; update-action: updatePrivacyRequest |
| `/admin/consentimentos` | admin | `@/pages/admin/UserConsentsPage.vue` | loader: listUserConsents |
| `/admin/saude` | admin | `@/pages/admin/SystemHealthPage.vue` | Usa serviços de API; fluxo específico |
| `/admin/erros` | admin | `@/pages/admin/ErrorLogsPage.vue` | Usa serviços de API; fluxo específico |
| `/admin/manutencao` | admin | `@/pages/admin/MaintenancePage.vue` | Usa serviços de API; fluxo específico |
| `/admin/backups` | admin | `@/pages/admin/BackupsPage.vue` | loader: listBackups; create-action: runBackup |
| `/admin/relatorios` | admin | `@/pages/admin/ReportsPage.vue` | Usa serviços de API; fluxo específico |
| `/admin/relatorios-operacionais` | admin | `@/pages/admin/OperationalReportsPage.vue` | Usa serviços de API; fluxo específico |
| `/admin/configuracoes` | admin | `@/pages/admin/SettingsPage.vue` | Usa serviços de API; fluxo específico |
| `/admin/tenants` | admin | `@/pages/admin/TenantsPage.vue` | loader: listTenants; create-action: createTenant; update-action: updateTenant |
| `/cliente/dashboard` | cliente | `@/pages/cliente/ClienteDashboard.vue` | Consultar componente e componentes filhos |
| `/cliente/dados` | cliente | `@/pages/cliente/MeusDadosPage.vue` | loader: listClients |
| `/cliente/servicos` | cliente | `@/pages/cliente/MeusServicosPage.vue` | loader: listServiceProjects |
| `/cliente/orcamentos` | cliente | `@/pages/cliente/MeusOrcamentosPage.vue` | loader: listQuotes |
| `/cliente/orcamentos/:id` | cliente | `@/pages/cliente/MeuOrcamentoDetalhePage.vue` | Consultar componente e componentes filhos |
| `/cliente/aceites` | cliente | `@/pages/cliente/MeusAceitesPage.vue` | loader: listDigitalAcceptances |
| `/cliente/solicitar-servico` | cliente | `@/pages/cliente/SolicitarServicoPage.vue` | Usa serviços de API; fluxo específico |
| `/cliente/contratos` | cliente | `@/pages/cliente/MeusContratosPage.vue` | loader: listContracts |
| `/cliente/agenda` | cliente | `@/pages/cliente/MinhaAgendaPage.vue` | loader: listAppointments |
| `/cliente/ordens-servico` | cliente | `@/pages/cliente/MinhasOrdensServicoPage.vue` | loader: listServiceOrders |
| `/cliente/equipamentos` | cliente | `@/pages/cliente/MeusEquipamentosPage.vue` | loader: listClientEquipments |
| `/cliente/chamados` | cliente | `@/pages/cliente/MeusChamadosPage.vue` | loader: listSupportTickets; create-action: createSupportTicket; update-action: updateSupportTicket |
| `/cliente/faturas` | cliente | `@/pages/cliente/MinhasFaturasPage.vue` | loader: listInvoices |
| `/cliente/documentos` | cliente | `@/pages/cliente/MeusDocumentosPage.vue` | loader: listDocuments |
| `/cliente/pdfs` | cliente | `@/pages/cliente/MeusPdfsPage.vue` | loader: listDocuments |
| `/cliente/mensagens` | cliente | `@/pages/cliente/MinhasMensagensPage.vue` | loader: listClientMessages; create-action: createClientMessage |
| `/cliente/cobrancas` | cliente | `@/pages/cliente/MinhasCobrancasPage.vue` | loader: listInvoices |
| `/cliente/privacidade` | cliente | `@/pages/cliente/MinhaPrivacidadePage.vue` | loader: listPrivacyRequests; create-action: createPrivacyRequest |
| `/cliente/consentimentos` | cliente | `@/pages/cliente/MeusConsentimentosPage.vue` | loader: listUserConsents |
| `/cliente/sessoes` | cliente | `@/pages/cliente/MinhasSessoesPage.vue` | loader: listUserSessions; remove-action: revokeUserSession |
| `/cliente/avaliar-atendimento` | cliente | `@/pages/cliente/AvaliarAtendimentoPage.vue` | loader: listServiceRatings; create-action: createServiceRating |
| `/suporte/dashboard` | suporte | `@/pages/suporte/SuporteDashboard.vue` | Consultar componente e componentes filhos |
| `/suporte/chamados` | suporte | `@/pages/suporte/ChamadosPage.vue` | loader: listSupportTickets; create-action: createSupportTicket; update-action: updateSupportTicket |
| `/suporte/fila` | suporte | `@/pages/suporte/FilaAtendimentoPage.vue` | Consultar componente e componentes filhos |
| `/suporte/produtividade` | suporte | `@/pages/suporte/ProdutividadePage.vue` | loader: productivityDashboard |
| `/suporte/agenda` | suporte | `@/pages/suporte/AgendaSuportePage.vue` | Consultar componente e componentes filhos |
| `/suporte/ordens-servico` | suporte | `@/pages/suporte/OrdensServicoPage.vue` | Consultar componente e componentes filhos |
| `/suporte/equipamentos` | suporte | `@/pages/suporte/EquipamentosClientePage.vue` | Consultar componente e componentes filhos |
| `/suporte/clientes` | suporte | `@/pages/suporte/ClientesSuportePage.vue` | loader: listClients |
| `/suporte/historico` | suporte | `@/pages/suporte/HistoricoPage.vue` | Consultar componente e componentes filhos |
| `/suporte/slas` | suporte | `@/pages/suporte/SupportSlasPage.vue` | loader: listSupportSlas; create-action: createSupportSla; update-action: updateSupportSla; remove-action: deleteSupportSla |
| `/suporte/base-conhecimento` | suporte | `@/pages/suporte/KnowledgeBasePage.vue` | loader: listKnowledgeArticles; create-action: createKnowledgeArticle; update-action: updateKnowledgeArticle |
| `/financeiro/dashboard` | financeiro | `@/pages/financeiro/FinanceiroDashboard.vue` | Consultar componente e componentes filhos |
| `/financeiro/contas-receber` | financeiro | `@/pages/financeiro/ContasReceberPage.vue` | loader: listInvoices; create-action: createInvoice; update-action: updateInvoice; remove-action: cancelInvoice |
| `/financeiro/contas-pagar` | financeiro | `@/pages/financeiro/ContasPagarPage.vue` | Consultar componente e componentes filhos |
| `/financeiro/faturas` | financeiro | `@/pages/financeiro/FaturasPage.vue` | loader: listInvoices; create-action: createInvoice; update-action: updateInvoice; remove-action: cancelInvoice |
| `/financeiro/pagamentos` | financeiro | `@/pages/financeiro/PagamentosPage.vue` | loader: listPayments; create-action: createPayment |
| `/financeiro/servicos-recorrentes` | financeiro | `@/pages/financeiro/RecurringServicesPage.vue` | loader: listRecurringServices; create-action: createRecurringService; update-action: updateRecurringService; remove-action: deleteRecurringService |
| `/financeiro/cadastros` | financeiro | `@/pages/financeiro/FinancialReferencesPage.vue` | loader: current.loader; create-action: current.create |
| `/financeiro/contratos` | financeiro | `@/pages/admin/ContractsPage.vue` | loader: listContracts; create-action: createContract; update-action: updateContract; remove-action: deleteContract |
| `/financeiro/relatorios` | financeiro | `@/pages/financeiro/RelatoriosFinanceirosPage.vue` | Consultar componente e componentes filhos |
| `/financeiro/fluxo-caixa` | financeiro | `@/pages/financeiro/CashFlowPage.vue` | loader: listCashFlows; create-action: createCashFlow; update-action: updateCashFlow |
| `/financeiro/despesas` | financeiro | `@/pages/financeiro/ExpensesPage.vue` | loader: listExpenses; create-action: createExpense; update-action: updateExpense |
| `/financeiro/comissoes` | financeiro | `@/pages/financeiro/CommissionsPage.vue` | loader: listCommissions; create-action: createCommission; update-action: updateCommission |
| `/financeiro/metas` | financeiro | `@/pages/financeiro/GoalsPage.vue` | loader: listGoals; create-action: createGoal; update-action: updateGoal |
| `/financeiro/bi` | financeiro | `@/pages/financeiro/BusinessIntelligencePage.vue` | loader: businessIntelligence |
| `/financeiro/dre` | financeiro | `@/pages/financeiro/DrePage.vue` | loader: dreReport |
| `/financeiro/lembretes` | financeiro | `@/pages/financeiro/ReminderLogsPage.vue` | Consultar componente e componentes filhos |
| `/funcionario/dashboard` | funcionario | `@/pages/funcionario/FuncionarioDashboard.vue` | Consultar componente e componentes filhos |
| `/funcionario/perfil` | funcionario | `@/pages/ProfilePage.vue` | Usa serviços de API; fluxo específico |
| `/funcionario/tarefas` | funcionario | `@/pages/funcionario/MinhasTarefasPage.vue` | loader: listEmployeeTasks; update-action: updateEmployeeTask |
| `/funcionario/tarefas-detalhe` | funcionario | `@/pages/funcionario/MinhasTarefasDetalhePage.vue` | loader: listEmployeeTasks |
| `/funcionario/ponto` | funcionario | `@/pages/funcionario/MeuPontoPage.vue` | loader: listTimeEntries; create-action: createTimeEntry |
| `/funcionario/ferias` | funcionario | `@/pages/funcionario/MinhasFeriasPage.vue` | loader: listVacations; create-action: createVacation |
| `/funcionario/beneficios` | funcionario | `@/pages/funcionario/MeusBeneficiosPage.vue` | loader: listEmployeeBenefits |
| `/funcionario/folha` | funcionario | `@/pages/funcionario/MinhaFolhaPage.vue` | loader: listPayrolls |
| `/funcionario/documentos` | funcionario | `@/pages/funcionario/MeusDocumentosPage.vue` | loader: listEmployeeDocuments |
| `/funcionario/produtividade` | funcionario | `@/pages/funcionario/ProdutividadePage.vue` | loader: productivityDashboard |
| `/funcionario/agenda` | funcionario | `@/pages/funcionario/MinhaAgendaPage.vue` | loader: listAppointments |
| `/funcionario/ordens-servico` | funcionario | `@/pages/funcionario/MinhasOrdensServicoPage.vue` | loader: listServiceOrders |
| `/funcionario/estoque` | funcionario | `@/pages/funcionario/EstoqueDisponivelPage.vue` | loader: listStockItems |
| `/funcionario/projetos` | funcionario | `@/pages/funcionario/MeusProjetosPage.vue` | loader: listServiceProjects |
| `/funcionario/chamados` | funcionario | `@/pages/funcionario/ChamadosAtribuidosPage.vue` | loader: listSupportTickets; update-action: updateSupportTicket |
| `/funcionario/comunicados` | funcionario | `@/pages/funcionario/ComunicadosPage.vue` | loader: listAnnouncements |
| `/rh/dashboard` | rh | `@/pages/rh/RhDashboard.vue` | Consultar componente e componentes filhos |
| `/rh/funcionarios` | rh | `@/pages/admin/EmployeesPage.vue` | loader: listEmployees; create-action: createEmployee; update-action: updateEmployee; remove-action: deleteEmployee |
| `/rh/ponto` | rh | `@/pages/admin/TimeEntriesPage.vue` | loader: listTimeEntries |
| `/rh/jornadas` | rh | `@/pages/admin/WorkShiftsPage.vue` | loader: listWorkShifts; create-action: createWorkShift; update-action: updateWorkShift |
| `/rh/ferias` | rh | `@/pages/admin/VacationsPage.vue` | loader: listVacations; create-action: createVacation; update-action: updateVacation |
| `/rh/beneficios` | rh | `@/pages/admin/EmployeeBenefitsPage.vue` | loader: listEmployeeBenefits; create-action: createEmployeeBenefit; update-action: updateEmployeeBenefit |
| `/rh/folhas` | rh | `@/pages/admin/PayrollsPage.vue` | loader: listPayrolls; create-action: createPayroll; update-action: updatePayroll |
| `/rh/onboarding` | rh | `@/pages/admin/EmployeeOnboardingsPage.vue` | loader: listEmployeeOnboardings; create-action: createEmployeeOnboarding |
| `/rh/offboarding` | rh | `@/pages/admin/EmployeeOffboardingsPage.vue` | loader: listEmployeeOffboardings; create-action: createEmployeeOffboarding |
| `/rh/documentos` | rh | `@/pages/admin/EmployeeDocumentsPage.vue` | loader: listEmployeeDocuments; create-action: createEmployeeDocument |
| `/comercial/dashboard` | comercial | `@/pages/comercial/ComercialDashboard.vue` | Consultar componente e componentes filhos |
| `/comercial/leads` | comercial | `@/pages/admin/LeadsPage.vue` | loader: listLeads; create-action: createLead; update-action: updateLead |
| `/comercial/pipeline` | comercial | `@/pages/admin/ClientPipelinePage.vue` | loader: listClientPipeline; create-action: createClientPipeline; update-action: updateClientPipeline |
| `/comercial/orcamentos` | comercial | `@/pages/admin/QuotesPage.vue` | loader: listQuotes; create-action: createQuote; update-action: updateQuote |
| `/comercial/propostas` | comercial | `@/pages/admin/ProposalsPage.vue` | loader: listProposals; create-action: createProposal; update-action: updateProposal |
| `/comercial/clientes` | comercial | `@/pages/admin/ClientsPage.vue` | loader: listClients; create-action: createClient; update-action: updateClient; remove-action: deleteClient |
| `/customer-success/dashboard` | customer_success | `@/pages/customer-success/CustomerSuccessDashboard.vue` | Consultar componente e componentes filhos |
| `/customer-success/clientes` | customer_success | `@/pages/admin/ClientsPage.vue` | loader: listClients; create-action: createClient; update-action: updateClient; remove-action: deleteClient |
| `/customer-success/projetos` | customer_success | `@/pages/admin/ServiceProjectsPage.vue` | loader: listServiceProjects; create-action: createServiceProject; update-action: updateServiceProject; remove-action: deleteServiceProject |
| `/customer-success/chamados` | customer_success | `@/pages/suporte/ChamadosPage.vue` | loader: listSupportTickets; create-action: createSupportTicket; update-action: updateSupportTicket |
| `/customer-success/contratos` | customer_success | `@/pages/admin/ContractsPage.vue` | loader: listContracts; create-action: createContract; update-action: updateContract; remove-action: deleteContract |
| `/customer-success/documentos` | customer_success | `@/pages/admin/DocumentsPage.vue` | loader: listDocuments; create-action: createDocument; remove-action: deleteDocument |
| `/compliance/dashboard` | compliance | `@/pages/compliance/ComplianceDashboard.vue` | Consultar componente e componentes filhos |
| `/compliance/privacidade` | compliance | `@/pages/admin/PrivacyRequestsPage.vue` | loader: listPrivacyRequests; update-action: updatePrivacyRequest |
| `/compliance/consentimentos` | compliance | `@/pages/admin/UserConsentsPage.vue` | loader: listUserConsents |
| `/compliance/auditoria` | compliance | `@/pages/admin/AuditLogsPage.vue` | loader: listAuditLogs |
| `/compliance/seguranca` | compliance | `@/pages/admin/SecurityEventsPage.vue` | loader: listSecurityEvents |
| `/detalhes/clientes/:id` | Autenticado | `@/pages/details/ClientDetailPage.vue` | Consultar componente e componentes filhos |
| `/detalhes/chamados/:id` | Autenticado | `@/pages/details/TicketDetailPage.vue` | Consultar componente e componentes filhos |
| `/detalhes/faturas/:id` | Autenticado | `@/pages/details/InvoiceDetailPage.vue` | Consultar componente e componentes filhos |
| `/detalhes/contratos/:id` | Autenticado | `@/pages/details/ContractDetailPage.vue` | Consultar componente e componentes filhos |
| `/detalhes/propostas/:id` | Autenticado | `@/pages/details/ProposalDetailPage.vue` | Consultar componente e componentes filhos |
| `/detalhes/servicos/:id` | Autenticado | `@/pages/details/ServiceProjectDetailPage.vue` | Consultar componente e componentes filhos |
| `/detalhes/funcionarios/:id` | Autenticado | `@/pages/details/EmployeeDetailPage.vue` | Consultar componente e componentes filhos |
| `/:catchAll(.*)*` | Público | `@/pages/ErrorNotFound.vue` | Consultar componente e componentes filhos |
