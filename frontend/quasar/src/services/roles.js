export const roleOptions = [
  { label: 'Super Admin', value: 'super_admin' },
  { label: 'Admin', value: 'admin' },
  { label: 'Cliente', value: 'cliente' },
  { label: 'Suporte', value: 'suporte' },
  { label: 'Financeiro', value: 'financeiro' },
  { label: 'Funcionário', value: 'funcionario' },
  { label: 'RH', value: 'rh' },
  { label: 'Comercial', value: 'comercial' },
  { label: 'Customer Success', value: 'customer_success' },
  { label: 'Compliance', value: 'compliance' }
]

export const announcementRoleOptions = [
  { label: 'Todos', value: null },
  ...roleOptions
]
