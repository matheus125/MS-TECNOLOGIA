const routes = [
  {
    path: '/gestao/site-analytics',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: {
      requiresAuth: true,
      roles: ['admin', 'super_admin'],
      permission: 'site_analytics.view'
    },
    children: [
      {
        path: '',
        component: () => import('@/pages/admin/SiteAnalyticsPage.vue')
      }
    ]
  },
  {
    path: '/',
    redirect: '/login'
  },
  {
    path: '/login',
    component: () => import('@/layouts/PublicLayout.vue'),
    meta: { guest: true },
    children: [{ path: '', component: () => import('@/pages/LoginPage.vue') }]
  },
  {
    path: '/dashboard',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      { path: '', component: () => import('@/pages/DashboardPage.vue') }
    ]
  },
  {
    path: '/perfil',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true },
    children: [{ path: '', component: () => import('@/pages/ProfilePage.vue') }]
  },
  {
    path: '/403',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      { path: '', component: () => import('@/pages/ErrorForbidden.vue') }
    ]
  },
  {
    path: '/erro',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      { path: '', component: () => import('@/pages/ErrorGeneric.vue') }
    ]
  },
  {
    path: '/manutencao',
    component: () => import('@/layouts/PublicLayout.vue'),
    children: [
      { path: '', component: () => import('@/pages/MaintenancePage.vue') }
    ]
  },
  {
    path: '/superadmin',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true, roles: ['super_admin'] },
    children: [
      {
        path: 'dashboard',
        component: () => import('@/pages/superadmin/SuperAdminDashboard.vue')
      },
      {
        path: 'tenants',
        component: () => import('@/pages/superadmin/TenantsPage.vue')
      },
      {
        path: 'cadastros',
        component: () =>
          import('@/pages/superadmin/TenantRegistrationsPage.vue')
      },
      {
        path: 'planos',
        component: () => import('@/pages/superadmin/PlansPage.vue')
      },
      {
        path: 'assinaturas',
        component: () => import('@/pages/superadmin/SubscriptionsPage.vue')
      },
      {
        path: 'pagamentos',
        component: () => import('@/pages/superadmin/SaasPaymentsPage.vue')
      },
      {
        path: 'logs',
        component: () => import('@/pages/superadmin/GlobalLogsPage.vue')
      },
      {
        path: 'configuracoes',
        component: () => import('@/pages/superadmin/GlobalSettingsPage.vue')
      }
    ]
  },
  {
    path: '/admin',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true, roles: ['admin'] },
    children: [
      {
        path: 'dashboard',
        component: () => import('@/pages/admin/AdminDashboard.vue')
      },
      {
        path: 'clientes',
        component: () => import('@/pages/admin/ClientsPage.vue')
      },
      {
        path: 'leads',
        component: () => import('@/pages/admin/LeadsPage.vue')
      },
      {
        path: 'orcamentos',
        component: () => import('@/pages/admin/QuotesPage.vue')
      },
      {
        path: 'orcamentos/:id',
        component: () => import('@/pages/admin/QuoteDetailPage.vue')
      },
      {
        path: 'projetos',
        component: () => import('@/pages/admin/ServiceProjectsPage.vue')
      },
      {
        path: 'propostas',
        component: () => import('@/pages/admin/ProposalsPage.vue')
      },
      {
        path: 'pipeline',
        component: () => import('@/pages/admin/ClientPipelinePage.vue')
      },
      {
        path: 'contratos',
        component: () => import('@/pages/admin/ContractsPage.vue')
      },
      {
        path: 'documentos',
        component: () => import('@/pages/admin/DocumentsPage.vue')
      },
      {
        path: 'modelos-documentos',
        component: () => import('@/pages/admin/DocumentTemplatesPage.vue')
      },
      {
        path: 'emails',
        component: () => import('@/pages/admin/EmailLogsPage.vue')
      },
      {
        path: 'lembretes',
        component: () => import('@/pages/admin/ReminderLogsPage.vue')
      },
      {
        path: 'mensagens-clientes',
        component: () => import('@/pages/admin/ClientMessagesPage.vue')
      },
      {
        path: 'whatsapp',
        component: () => import('@/pages/admin/WhatsappMessagesPage.vue')
      },
      {
        path: 'agenda',
        component: () => import('@/pages/admin/AppointmentsPage.vue')
      },
      {
        path: 'ordens-servico',
        component: () => import('@/pages/admin/ServiceOrdersPage.vue')
      },
      {
        path: 'equipamentos',
        component: () => import('@/pages/admin/ClientEquipmentsPage.vue')
      },
      {
        path: 'estoque',
        component: () => import('@/pages/admin/StockItemsPage.vue')
      },
      {
        path: 'estoque-movimentos',
        component: () => import('@/pages/admin/StockMovementsPage.vue')
      },
      {
        path: 'funcionarios',
        component: () => import('@/pages/admin/EmployeesPage.vue')
      },
      {
        path: 'suporte',
        component: () => import('@/pages/suporte/ChamadosPage.vue')
      },
      {
        path: 'fila-atendimento',
        component: () => import('@/pages/admin/SupportQueuePage.vue')
      },
      {
        path: 'automacoes',
        component: () => import('@/pages/admin/AutomationRulesPage.vue')
      },
      {
        path: 'automacoes-logs',
        component: () => import('@/pages/admin/AutomationLogsPage.vue')
      },
      {
        path: 'produtividade',
        component: () => import('@/pages/admin/ProductivityDashboardPage.vue')
      },
      {
        path: 'avaliacoes',
        component: () => import('@/pages/admin/ServiceRatingsPage.vue')
      },
      {
        path: 'solicitacoes-suporte',
        component: () => import('@/pages/admin/PublicSupportRequestsPage.vue')
      },
      {
        path: 'candidaturas',
        component: () => import('@/pages/admin/JobApplicationsPage.vue')
      },
      {
        path: 'financeiro',
        component: () => import('@/pages/financeiro/FaturasPage.vue')
      },
      {
        path: 'fluxo-caixa',
        component: () => import('@/pages/financeiro/CashFlowPage.vue')
      },
      {
        path: 'despesas',
        component: () => import('@/pages/financeiro/ExpensesPage.vue')
      },
      {
        path: 'comissoes',
        component: () => import('@/pages/admin/CommissionsPage.vue')
      },
      {
        path: 'metas',
        component: () => import('@/pages/admin/GoalsPage.vue')
      },
      {
        path: 'bi',
        component: () => import('@/pages/admin/BusinessIntelligencePage.vue')
      },
      {
        path: 'rh',
        component: () => import('@/pages/admin/HrDashboardPage.vue')
      },
      {
        path: 'ponto',
        component: () => import('@/pages/admin/TimeEntriesPage.vue')
      },
      {
        path: 'jornadas',
        component: () => import('@/pages/admin/WorkShiftsPage.vue')
      },
      {
        path: 'ferias',
        component: () => import('@/pages/admin/VacationsPage.vue')
      },
      {
        path: 'beneficios',
        component: () => import('@/pages/admin/EmployeeBenefitsPage.vue')
      },
      {
        path: 'folhas',
        component: () => import('@/pages/admin/PayrollsPage.vue')
      },
      {
        path: 'onboarding',
        component: () => import('@/pages/admin/EmployeeOnboardingsPage.vue')
      },
      {
        path: 'offboarding',
        component: () => import('@/pages/admin/EmployeeOffboardingsPage.vue')
      },
      {
        path: 'documentos-funcionarios',
        component: () => import('@/pages/admin/EmployeeDocumentsPage.vue')
      },
      {
        path: 'usuarios',
        component: () => import('@/pages/admin/UsersPage.vue')
      },
      {
        path: 'comunicados',
        component: () => import('@/pages/admin/AnnouncementsPage.vue')
      },
      {
        path: 'auditoria',
        component: () => import('@/pages/admin/AuditLogsPage.vue')
      },
      {
        path: 'seguranca',
        component: () => import('@/pages/admin/SecurityEventsPage.vue')
      },
      {
        path: 'permissoes',
        component: () => import('@/pages/admin/PermissionsPage.vue')
      },
      {
        path: 'sessoes',
        component: () => import('@/pages/admin/UserSessionsPage.vue')
      },
      {
        path: 'privacidade',
        component: () => import('@/pages/admin/PrivacyRequestsPage.vue')
      },
      {
        path: 'consentimentos',
        component: () => import('@/pages/admin/UserConsentsPage.vue')
      },
      {
        path: 'saude',
        component: () => import('@/pages/admin/SystemHealthPage.vue')
      },
      {
        path: 'erros',
        component: () => import('@/pages/admin/ErrorLogsPage.vue')
      },
      {
        path: 'manutencao',
        component: () => import('@/pages/admin/MaintenancePage.vue')
      },
      {
        path: 'backups',
        component: () => import('@/pages/admin/BackupsPage.vue')
      },
      {
        path: 'relatorios',
        component: () => import('@/pages/admin/ReportsPage.vue')
      },
      {
        path: 'relatorios-operacionais',
        component: () => import('@/pages/admin/OperationalReportsPage.vue')
      },
      {
        path: 'configuracoes',
        component: () => import('@/pages/admin/SettingsPage.vue')
      },
      {
        path: 'tenants',
        component: () => import('@/pages/admin/TenantsPage.vue')
      }
    ]
  },
  {
    path: '/cliente',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true, roles: ['cliente'] },
    children: [
      {
        path: 'dashboard',
        component: () => import('@/pages/cliente/ClienteDashboard.vue')
      },
      {
        path: 'dados',
        component: () => import('@/pages/cliente/MeusDadosPage.vue')
      },
      {
        path: 'servicos',
        component: () => import('@/pages/cliente/MeusServicosPage.vue')
      },
      {
        path: 'orcamentos',
        component: () => import('@/pages/cliente/MeusOrcamentosPage.vue')
      },
      {
        path: 'orcamentos/:id',
        component: () => import('@/pages/cliente/MeuOrcamentoDetalhePage.vue')
      },
      {
        path: 'aceites',
        component: () => import('@/pages/cliente/MeusAceitesPage.vue')
      },
      {
        path: 'solicitar-servico',
        component: () => import('@/pages/cliente/SolicitarServicoPage.vue')
      },
      {
        path: 'contratos',
        component: () => import('@/pages/cliente/MeusContratosPage.vue')
      },
      {
        path: 'agenda',
        component: () => import('@/pages/cliente/MinhaAgendaPage.vue')
      },
      {
        path: 'ordens-servico',
        component: () => import('@/pages/cliente/MinhasOrdensServicoPage.vue')
      },
      {
        path: 'equipamentos',
        component: () => import('@/pages/cliente/MeusEquipamentosPage.vue')
      },
      {
        path: 'chamados',
        component: () => import('@/pages/cliente/MeusChamadosPage.vue')
      },
      {
        path: 'faturas',
        component: () => import('@/pages/cliente/MinhasFaturasPage.vue')
      },
      {
        path: 'documentos',
        component: () => import('@/pages/cliente/MeusDocumentosPage.vue')
      },
      {
        path: 'pdfs',
        component: () => import('@/pages/cliente/MeusPdfsPage.vue')
      },
      {
        path: 'mensagens',
        component: () => import('@/pages/cliente/MinhasMensagensPage.vue')
      },
      {
        path: 'cobrancas',
        component: () => import('@/pages/cliente/MinhasCobrancasPage.vue')
      },
      {
        path: 'privacidade',
        component: () => import('@/pages/cliente/MinhaPrivacidadePage.vue')
      },
      {
        path: 'consentimentos',
        component: () => import('@/pages/cliente/MeusConsentimentosPage.vue')
      },
      {
        path: 'sessoes',
        component: () => import('@/pages/cliente/MinhasSessoesPage.vue')
      },
      {
        path: 'avaliar-atendimento',
        component: () => import('@/pages/cliente/AvaliarAtendimentoPage.vue')
      }
    ]
  },
  {
    path: '/suporte',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true, roles: ['suporte'] },
    children: [
      {
        path: 'dashboard',
        component: () => import('@/pages/suporte/SuporteDashboard.vue')
      },
      {
        path: 'chamados',
        component: () => import('@/pages/suporte/ChamadosPage.vue')
      },
      {
        path: 'fila',
        component: () => import('@/pages/suporte/FilaAtendimentoPage.vue')
      },
      {
        path: 'produtividade',
        component: () => import('@/pages/suporte/ProdutividadePage.vue')
      },
      {
        path: 'agenda',
        component: () => import('@/pages/suporte/AgendaSuportePage.vue')
      },
      {
        path: 'ordens-servico',
        component: () => import('@/pages/suporte/OrdensServicoPage.vue')
      },
      {
        path: 'equipamentos',
        component: () => import('@/pages/suporte/EquipamentosClientePage.vue')
      },
      {
        path: 'clientes',
        component: () => import('@/pages/suporte/ClientesSuportePage.vue')
      },
      {
        path: 'historico',
        component: () => import('@/pages/suporte/HistoricoPage.vue')
      },
      {
        path: 'slas',
        component: () => import('@/pages/suporte/SupportSlasPage.vue')
      },
      {
        path: 'base-conhecimento',
        component: () => import('@/pages/suporte/KnowledgeBasePage.vue')
      }
    ]
  },
  {
    path: '/financeiro',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true, roles: ['financeiro'] },
    children: [
      {
        path: 'dashboard',
        component: () => import('@/pages/financeiro/FinanceiroDashboard.vue')
      },
      {
        path: 'contas-receber',
        component: () => import('@/pages/financeiro/ContasReceberPage.vue')
      },
      {
        path: 'contas-pagar',
        component: () => import('@/pages/financeiro/ContasPagarPage.vue')
      },
      {
        path: 'faturas',
        component: () => import('@/pages/financeiro/FaturasPage.vue')
      },
      {
        path: 'pagamentos',
        component: () => import('@/pages/financeiro/PagamentosPage.vue')
      },
      {
        path: 'servicos-recorrentes',
        component: () => import('@/pages/financeiro/RecurringServicesPage.vue')
      },
      {
        path: 'cadastros',
        component: () =>
          import('@/pages/financeiro/FinancialReferencesPage.vue')
      },
      {
        path: 'contratos',
        component: () => import('@/pages/admin/ContractsPage.vue')
      },
      {
        path: 'relatorios',
        component: () =>
          import('@/pages/financeiro/RelatoriosFinanceirosPage.vue')
      },
      {
        path: 'fluxo-caixa',
        component: () => import('@/pages/financeiro/CashFlowPage.vue')
      },
      {
        path: 'despesas',
        component: () => import('@/pages/financeiro/ExpensesPage.vue')
      },
      {
        path: 'comissoes',
        component: () => import('@/pages/financeiro/CommissionsPage.vue')
      },
      {
        path: 'metas',
        component: () => import('@/pages/financeiro/GoalsPage.vue')
      },
      {
        path: 'bi',
        component: () =>
          import('@/pages/financeiro/BusinessIntelligencePage.vue')
      },
      {
        path: 'dre',
        component: () => import('@/pages/financeiro/DrePage.vue')
      },
      {
        path: 'lembretes',
        component: () => import('@/pages/financeiro/ReminderLogsPage.vue')
      }
    ]
  },
  {
    path: '/funcionario',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true, roles: ['funcionario'] },
    children: [
      {
        path: 'dashboard',
        component: () => import('@/pages/funcionario/FuncionarioDashboard.vue')
      },
      {
        path: 'perfil',
        component: () => import('@/pages/ProfilePage.vue')
      },
      {
        path: 'tarefas',
        component: () => import('@/pages/funcionario/MinhasTarefasPage.vue')
      },
      {
        path: 'tarefas-detalhe',
        component: () =>
          import('@/pages/funcionario/MinhasTarefasDetalhePage.vue')
      },
      {
        path: 'ponto',
        component: () => import('@/pages/funcionario/MeuPontoPage.vue')
      },
      {
        path: 'ferias',
        component: () => import('@/pages/funcionario/MinhasFeriasPage.vue')
      },
      {
        path: 'beneficios',
        component: () => import('@/pages/funcionario/MeusBeneficiosPage.vue')
      },
      {
        path: 'folha',
        component: () => import('@/pages/funcionario/MinhaFolhaPage.vue')
      },
      {
        path: 'documentos',
        component: () => import('@/pages/funcionario/MeusDocumentosPage.vue')
      },
      {
        path: 'produtividade',
        component: () => import('@/pages/funcionario/ProdutividadePage.vue')
      },
      {
        path: 'agenda',
        component: () => import('@/pages/funcionario/MinhaAgendaPage.vue')
      },
      {
        path: 'ordens-servico',
        component: () =>
          import('@/pages/funcionario/MinhasOrdensServicoPage.vue')
      },
      {
        path: 'estoque',
        component: () => import('@/pages/funcionario/EstoqueDisponivelPage.vue')
      },
      {
        path: 'projetos',
        component: () => import('@/pages/funcionario/MeusProjetosPage.vue')
      },
      {
        path: 'chamados',
        component: () =>
          import('@/pages/funcionario/ChamadosAtribuidosPage.vue')
      },
      {
        path: 'comunicados',
        component: () => import('@/pages/funcionario/ComunicadosPage.vue')
      }
    ]
  },
  {
    path: '/rh',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true, roles: ['rh'] },
    children: [
      {
        path: 'dashboard',
        component: () => import('@/pages/rh/RhDashboard.vue')
      },
      {
        path: 'funcionarios',
        component: () => import('@/pages/admin/EmployeesPage.vue')
      },
      {
        path: 'ponto',
        component: () => import('@/pages/admin/TimeEntriesPage.vue')
      },
      {
        path: 'jornadas',
        component: () => import('@/pages/admin/WorkShiftsPage.vue')
      },
      {
        path: 'ferias',
        component: () => import('@/pages/admin/VacationsPage.vue')
      },
      {
        path: 'beneficios',
        component: () => import('@/pages/admin/EmployeeBenefitsPage.vue')
      },
      {
        path: 'folhas',
        component: () => import('@/pages/admin/PayrollsPage.vue')
      },
      {
        path: 'onboarding',
        component: () => import('@/pages/admin/EmployeeOnboardingsPage.vue')
      },
      {
        path: 'offboarding',
        component: () => import('@/pages/admin/EmployeeOffboardingsPage.vue')
      },
      {
        path: 'documentos',
        component: () => import('@/pages/admin/EmployeeDocumentsPage.vue')
      }
    ]
  },
  {
    path: '/comercial',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true, roles: ['comercial'] },
    children: [
      {
        path: 'dashboard',
        component: () => import('@/pages/comercial/ComercialDashboard.vue')
      },
      { path: 'leads', component: () => import('@/pages/admin/LeadsPage.vue') },
      {
        path: 'pipeline',
        component: () => import('@/pages/admin/ClientPipelinePage.vue')
      },
      {
        path: 'orcamentos',
        component: () => import('@/pages/admin/QuotesPage.vue')
      },
      {
        path: 'propostas',
        component: () => import('@/pages/admin/ProposalsPage.vue')
      },
      {
        path: 'clientes',
        component: () => import('@/pages/admin/ClientsPage.vue')
      }
    ]
  },
  {
    path: '/customer-success',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true, roles: ['admin', 'customer_success'] },
    children: [
      {
        path: 'dashboard',
        component: () =>
          import('@/pages/customer-success/CustomerSuccessDashboard.vue')
      },
      {
        path: 'clientes',
        component: () => import('@/pages/admin/ClientsPage.vue')
      },
      {
        path: 'projetos',
        component: () => import('@/pages/admin/ServiceProjectsPage.vue')
      },
      {
        path: 'chamados',
        component: () => import('@/pages/suporte/ChamadosPage.vue')
      },
      {
        path: 'contratos',
        component: () => import('@/pages/admin/ContractsPage.vue')
      },
      {
        path: 'documentos',
        component: () => import('@/pages/admin/DocumentsPage.vue')
      }
    ]
  },
  {
    path: '/compliance',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true, roles: ['compliance'] },
    children: [
      {
        path: 'dashboard',
        component: () => import('@/pages/compliance/ComplianceDashboard.vue')
      },
      {
        path: 'privacidade',
        component: () => import('@/pages/admin/PrivacyRequestsPage.vue')
      },
      {
        path: 'consentimentos',
        component: () => import('@/pages/admin/UserConsentsPage.vue')
      },
      {
        path: 'auditoria',
        component: () => import('@/pages/admin/AuditLogsPage.vue')
      },
      {
        path: 'seguranca',
        component: () => import('@/pages/admin/SecurityEventsPage.vue')
      }
    ]
  },

  {
    path: '/detalhes',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      {
        path: 'clientes/:id',
        component: () => import('@/pages/details/ClientDetailPage.vue')
      },
      {
        path: 'chamados/:id',
        component: () => import('@/pages/details/TicketDetailPage.vue')
      },
      {
        path: 'faturas/:id',
        component: () => import('@/pages/details/InvoiceDetailPage.vue')
      },
      {
        path: 'contratos/:id',
        component: () => import('@/pages/details/ContractDetailPage.vue')
      },
      {
        path: 'propostas/:id',
        component: () => import('@/pages/details/ProposalDetailPage.vue')
      },
      {
        path: 'servicos/:id',
        component: () => import('@/pages/details/ServiceProjectDetailPage.vue')
      },
      {
        path: 'funcionarios/:id',
        component: () => import('@/pages/details/EmployeeDetailPage.vue')
      }
    ]
  },

  {
    path: '/:catchAll(.*)*',
    component: () => import('@/layouts/PublicLayout.vue'),
    children: [
      { path: '', component: () => import('@/pages/ErrorNotFound.vue') }
    ]
  }
]

export default routes
