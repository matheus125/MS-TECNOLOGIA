export const roleHome = {
  super_admin: '/superadmin/dashboard',
  admin: '/admin/dashboard',
  cliente: '/cliente/dashboard',
  suporte: '/suporte/dashboard',
  financeiro: '/financeiro/dashboard',
  funcionario: '/funcionario/dashboard',
  rh: '/rh/dashboard',
  comercial: '/comercial/dashboard',
  customer_success: '/customer-success/dashboard',
  compliance: '/compliance/dashboard'
}

export const roleLabels = {
  super_admin: 'Super Admin',
  admin: 'Área Administrativa',
  cliente: 'Área do Cliente',
  suporte: 'Área de Suporte',
  financeiro: 'Área Financeira',
  funcionario: 'Área de Funcionários',
  rh: 'Área RH',
  comercial: 'Área Comercial',
  customer_success: 'Customer Success',
  compliance: 'Compliance'
}

export const menus = {
  super_admin: [
    {
      label: 'Inteligência do Site',
      icon: 'analytics',
      to: '/gestao/site-analytics',
      permission: 'site_analytics.view'
    },
    { label: 'Dashboard', icon: 'dashboard', to: '/superadmin/dashboard' },
    { label: 'Empresas', icon: 'domain', to: '/superadmin/tenants' },
    {
      label: 'Cadastros',
      icon: 'app_registration',
      to: '/superadmin/cadastros'
    },
    { label: 'Planos', icon: 'workspace_premium', to: '/superadmin/planos' },
    {
      label: 'Assinaturas',
      icon: 'subscriptions',
      to: '/superadmin/assinaturas'
    },
    {
      label: 'Pagamentos SaaS',
      icon: 'payments',
      to: '/superadmin/pagamentos'
    },
    { label: 'Logs globais', icon: 'manage_search', to: '/superadmin/logs' },
    {
      label: 'Configurações',
      icon: 'settings',
      to: '/superadmin/configuracoes'
    }
  ],
  admin: [
    {
      label: 'Inteligência do Site',
      icon: 'analytics',
      to: '/gestao/site-analytics',
      permission: 'site_analytics.view'
    },
    { label: 'Dashboard', icon: 'dashboard', to: '/admin/dashboard' },
    { label: 'Meu Perfil', icon: 'person', to: '/perfil' },
    { label: 'Clientes', icon: 'groups', to: '/admin/clientes' },
    { label: 'Leads', icon: 'person_add', to: '/admin/leads' },
    { label: 'Orçamentos', icon: 'request_quote', to: '/admin/orcamentos' },
    { label: 'Projetos', icon: 'work', to: '/admin/projetos' },
    { label: 'Propostas', icon: 'request_quote', to: '/admin/propostas' },
    { label: 'Pipeline', icon: 'account_tree', to: '/admin/pipeline' },
    { label: 'Contratos', icon: 'description', to: '/admin/contratos' },
    { label: 'Documentos', icon: 'folder', to: '/admin/documentos' },
    {
      label: 'Modelos',
      icon: 'article',
      to: '/admin/modelos-documentos'
    },
    { label: 'Emails', icon: 'mail', to: '/admin/emails' },
    { label: 'Lembretes', icon: 'notifications', to: '/admin/lembretes' },
    {
      label: 'Mensagens',
      icon: 'forum',
      to: '/admin/mensagens-clientes'
    },
    { label: 'WhatsApp', icon: 'chat', to: '/admin/whatsapp' },
    { label: 'Agenda', icon: 'event', to: '/admin/agenda' },
    {
      label: 'Ordens de Serviço',
      icon: 'engineering',
      to: '/admin/ordens-servico'
    },
    { label: 'Equipamentos', icon: 'devices_other', to: '/admin/equipamentos' },
    { label: 'Estoque', icon: 'inventory_2', to: '/admin/estoque' },
    {
      label: 'Movimentações',
      icon: 'sync_alt',
      to: '/admin/estoque-movimentos'
    },
    { label: 'Funcionários', icon: 'badge', to: '/admin/funcionarios' },
    { label: 'Suporte', icon: 'support_agent', to: '/admin/suporte' },
    { label: 'Fila', icon: 'queue', to: '/admin/fila-atendimento' },
    { label: 'Automações', icon: 'auto_mode', to: '/admin/automacoes' },
    {
      label: 'Produtividade',
      icon: 'speed',
      to: '/admin/produtividade'
    },
    { label: 'Avaliações', icon: 'star_rate', to: '/admin/avaliacoes' },
    {
      label: 'Suporte Público',
      icon: 'contact_support',
      to: '/admin/solicitacoes-suporte'
    },
    { label: 'Candidaturas', icon: 'work_history', to: '/admin/candidaturas' },
    { label: 'Financeiro', icon: 'payments', to: '/admin/financeiro' },
    {
      label: 'Fluxo de Caixa',
      icon: 'account_balance',
      to: '/admin/fluxo-caixa'
    },
    { label: 'Despesas', icon: 'receipt', to: '/admin/despesas' },
    { label: 'Comissões', icon: 'price_check', to: '/admin/comissoes' },
    { label: 'Metas', icon: 'flag', to: '/admin/metas' },
    { label: 'BI', icon: 'insights', to: '/admin/bi' },
    { label: 'RH', icon: 'diversity_3', to: '/admin/rh' },
    { label: 'Comunicados', icon: 'campaign', to: '/admin/comunicados' },
    { label: 'Auditoria', icon: 'manage_search', to: '/admin/auditoria' },
    { label: 'Segurança', icon: 'security', to: '/admin/seguranca' },
    {
      label: 'Permissões',
      icon: 'admin_panel_settings',
      to: '/admin/permissoes'
    },
    { label: 'Sessões', icon: 'devices', to: '/admin/sessoes' },
    { label: 'LGPD', icon: 'privacy_tip', to: '/admin/privacidade' },
    { label: 'Saúde', icon: 'monitor_heart', to: '/admin/saude' },
    { label: 'Manutenção', icon: 'build', to: '/admin/manutencao' },
    { label: 'Backups', icon: 'backup', to: '/admin/backups' },
    { label: 'Usuários', icon: 'manage_accounts', to: '/admin/usuarios' },
    { label: 'Relatórios', icon: 'bar_chart', to: '/admin/relatorios' },
    {
      label: 'Operacional',
      icon: 'analytics',
      to: '/admin/relatorios-operacionais'
    },
    { label: 'Configurações', icon: 'settings', to: '/admin/configuracoes' },
    { label: 'Tenants', icon: 'domain', to: '/admin/tenants' }
  ],
  cliente: [
    { label: 'Dashboard', icon: 'dashboard', to: '/cliente/dashboard' },
    { label: 'Meu Perfil', icon: 'person', to: '/perfil' },
    { label: 'Meus Dados', icon: 'badge', to: '/cliente/dados' },
    { label: 'Meus Serviços', icon: 'work', to: '/cliente/servicos' },
    {
      label: 'Meus Orçamentos',
      icon: 'request_quote',
      to: '/cliente/orcamentos'
    },
    { label: 'Meus Aceites', icon: 'verified', to: '/cliente/aceites' },
    {
      label: 'Novo Serviço',
      icon: 'add_business',
      to: '/cliente/solicitar-servico'
    },
    { label: 'Meus Contratos', icon: 'description', to: '/cliente/contratos' },
    { label: 'Minha Agenda', icon: 'event', to: '/cliente/agenda' },
    { label: 'Minhas OS', icon: 'engineering', to: '/cliente/ordens-servico' },
    {
      label: 'Meus Equipamentos',
      icon: 'devices_other',
      to: '/cliente/equipamentos'
    },
    {
      label: 'Meus Chamados',
      icon: 'confirmation_number',
      to: '/cliente/chamados'
    },
    { label: 'Minhas Faturas', icon: 'receipt_long', to: '/cliente/faturas' },
    { label: 'Meus Documentos', icon: 'folder', to: '/cliente/documentos' },
    { label: 'Meus PDFs', icon: 'picture_as_pdf', to: '/cliente/pdfs' },
    { label: 'Mensagens', icon: 'forum', to: '/cliente/mensagens' },
    { label: 'Cobranças', icon: 'payments', to: '/cliente/cobrancas' },
    { label: 'Privacidade', icon: 'privacy_tip', to: '/cliente/privacidade' },
    {
      label: 'Consentimentos',
      icon: 'verified_user',
      to: '/cliente/consentimentos'
    },
    { label: 'Sessões', icon: 'devices', to: '/cliente/sessoes' },
    {
      label: 'Avaliar Atendimento',
      icon: 'star_rate',
      to: '/cliente/avaliar-atendimento'
    }
  ],
  suporte: [
    { label: 'Dashboard', icon: 'dashboard', to: '/suporte/dashboard' },
    { label: 'Meu Perfil', icon: 'person', to: '/perfil' },
    { label: 'Chamados', icon: 'confirmation_number', to: '/suporte/chamados' },
    { label: 'Fila', icon: 'queue', to: '/suporte/fila' },
    { label: 'Produtividade', icon: 'speed', to: '/suporte/produtividade' },
    { label: 'Agenda', icon: 'event', to: '/suporte/agenda' },
    {
      label: 'Ordens de Serviço',
      icon: 'engineering',
      to: '/suporte/ordens-servico'
    },
    {
      label: 'Equipamentos',
      icon: 'devices_other',
      to: '/suporte/equipamentos'
    },
    { label: 'SLAs', icon: 'timer', to: '/suporte/slas' },
    {
      label: 'Base de Conhecimento',
      icon: 'menu_book',
      to: '/suporte/base-conhecimento'
    },
    { label: 'Clientes', icon: 'groups', to: '/suporte/clientes' },
    { label: 'Histórico', icon: 'history', to: '/suporte/historico' }
  ],
  financeiro: [
    { label: 'Dashboard', icon: 'dashboard', to: '/financeiro/dashboard' },
    { label: 'Meu Perfil', icon: 'person', to: '/perfil' },
    {
      label: 'Contas a Receber',
      icon: 'trending_up',
      to: '/financeiro/contas-receber'
    },
    {
      label: 'Contas a Pagar',
      icon: 'trending_down',
      to: '/financeiro/contas-pagar'
    },
    { label: 'Faturas', icon: 'receipt_long', to: '/financeiro/faturas' },
    { label: 'Pagamentos', icon: 'paid', to: '/financeiro/pagamentos' },
    {
      label: 'Fluxo de Caixa',
      icon: 'account_balance',
      to: '/financeiro/fluxo-caixa'
    },
    { label: 'Despesas', icon: 'receipt', to: '/financeiro/despesas' },
    { label: 'Comissões', icon: 'price_check', to: '/financeiro/comissoes' },
    { label: 'Metas', icon: 'flag', to: '/financeiro/metas' },
    { label: 'BI', icon: 'insights', to: '/financeiro/bi' },
    { label: 'DRE', icon: 'summarize', to: '/financeiro/dre' },
    { label: 'Lembretes', icon: 'notifications', to: '/financeiro/lembretes' },
    { label: 'Cadastros', icon: 'category', to: '/financeiro/cadastros' },
    {
      label: 'Serviços recorrentes',
      icon: 'autorenew',
      to: '/financeiro/servicos-recorrentes'
    },
    { label: 'Contratos', icon: 'description', to: '/financeiro/contratos' },
    { label: 'Relatórios', icon: 'bar_chart', to: '/financeiro/relatorios' }
  ],
  funcionario: [
    { label: 'Dashboard', icon: 'dashboard', to: '/funcionario/dashboard' },
    { label: 'Meu Perfil', icon: 'person', to: '/perfil' },
    { label: 'Minhas Tarefas', icon: 'task_alt', to: '/funcionario/tarefas' },
    {
      label: 'Detalhe Tarefas',
      icon: 'comment',
      to: '/funcionario/tarefas-detalhe'
    },
    { label: 'Meu Ponto', icon: 'schedule', to: '/funcionario/ponto' },
    { label: 'Minhas Férias', icon: 'beach_access', to: '/funcionario/ferias' },
    { label: 'Benefícios', icon: 'redeem', to: '/funcionario/beneficios' },
    { label: 'Minha Folha', icon: 'payments', to: '/funcionario/folha' },
    { label: 'Documentos', icon: 'folder', to: '/funcionario/documentos' },
    { label: 'Produtividade', icon: 'speed', to: '/funcionario/produtividade' },
    { label: 'Minha Agenda', icon: 'event', to: '/funcionario/agenda' },
    {
      label: 'Minhas OS',
      icon: 'engineering',
      to: '/funcionario/ordens-servico'
    },
    { label: 'Estoque', icon: 'inventory_2', to: '/funcionario/estoque' },
    { label: 'Meus Projetos', icon: 'work', to: '/funcionario/projetos' },
    {
      label: 'Chamados Atribuídos',
      icon: 'assignment_ind',
      to: '/funcionario/chamados'
    },
    { label: 'Comunicados', icon: 'campaign', to: '/funcionario/comunicados' }
  ],
  rh: [
    { label: 'Dashboard', icon: 'dashboard', to: '/rh/dashboard' },
    { label: 'Meu Perfil', icon: 'person', to: '/perfil' },
    { label: 'Funcionários', icon: 'badge', to: '/rh/funcionarios' },
    { label: 'Ponto', icon: 'schedule', to: '/rh/ponto' },
    { label: 'Jornadas', icon: 'work_history', to: '/rh/jornadas' },
    { label: 'Férias', icon: 'beach_access', to: '/rh/ferias' },
    { label: 'Benefícios', icon: 'redeem', to: '/rh/beneficios' },
    { label: 'Folhas', icon: 'payments', to: '/rh/folhas' },
    { label: 'Onboarding', icon: 'playlist_add_check', to: '/rh/onboarding' },
    { label: 'Offboarding', icon: 'logout', to: '/rh/offboarding' },
    { label: 'Documentos', icon: 'folder', to: '/rh/documentos' }
  ],
  comercial: [
    { label: 'Dashboard', icon: 'dashboard', to: '/comercial/dashboard' },
    { label: 'Meu Perfil', icon: 'person', to: '/perfil' },
    { label: 'Leads', icon: 'person_add', to: '/comercial/leads' },
    { label: 'Pipeline', icon: 'account_tree', to: '/comercial/pipeline' },
    { label: 'Orçamentos', icon: 'request_quote', to: '/comercial/orcamentos' },
    { label: 'Propostas', icon: 'description', to: '/comercial/propostas' },
    { label: 'Clientes', icon: 'groups', to: '/comercial/clientes' }
  ],
  customer_success: [
    {
      label: 'Dashboard',
      icon: 'dashboard',
      to: '/customer-success/dashboard'
    },
    { label: 'Meu Perfil', icon: 'person', to: '/perfil' },
    { label: 'Clientes', icon: 'groups', to: '/customer-success/clientes' },
    { label: 'Projetos', icon: 'work', to: '/customer-success/projetos' },
    {
      label: 'Chamados',
      icon: 'support_agent',
      to: '/customer-success/chamados'
    },
    {
      label: 'Contratos',
      icon: 'description',
      to: '/customer-success/contratos'
    },
    { label: 'Documentos', icon: 'folder', to: '/customer-success/documentos' }
  ],
  compliance: [
    { label: 'Dashboard', icon: 'dashboard', to: '/compliance/dashboard' },
    { label: 'Meu Perfil', icon: 'person', to: '/perfil' },
    { label: 'LGPD', icon: 'privacy_tip', to: '/compliance/privacidade' },
    {
      label: 'Consentimentos',
      icon: 'verified_user',
      to: '/compliance/consentimentos'
    },
    { label: 'Auditoria', icon: 'manage_search', to: '/compliance/auditoria' },
    { label: 'Segurança', icon: 'security', to: '/compliance/seguranca' }
  ]
}
