const API_BASE_URL =
  import.meta.env.QCLI_API_BASE_URL ||
  import.meta.env.VITE_API_BASE_URL ||
  '/api'
const TOKEN_KEY = 'ms_tecnologia_token'
const USER_KEY = 'ms_tecnologia_user'

export function getToken() {
  return window.localStorage.getItem(TOKEN_KEY)
}

export function isAuthenticated() {
  return Boolean(getToken())
}

export function getStoredUser() {
  const user = window.localStorage.getItem(USER_KEY)
  return user ? JSON.parse(user) : null
}

export function getUserRole() {
  return getStoredUser()?.role || null
}

export function setToken(token) {
  window.localStorage.setItem(TOKEN_KEY, token)
}

export function setUser(user) {
  window.localStorage.setItem(USER_KEY, JSON.stringify(user))
}

export function clearToken() {
  window.localStorage.removeItem(TOKEN_KEY)
  window.localStorage.removeItem(USER_KEY)
}

function withQuery(path, params = {}) {
  const query = new URLSearchParams()

  Object.entries(params).forEach(([key, value]) => {
    if (value !== undefined && value !== null && value !== '') {
      query.set(key, value)
    }
  })

  const suffix = query.toString()
  return suffix ? `${path}?${suffix}` : path
}

export async function request(path, options = {}) {
  const headers = {
    Accept: 'application/json',
    'Content-Type': 'application/json',
    ...options.headers
  }

  const token = getToken()
  if (token) {
    headers.Authorization = `Bearer ${token}`
  }

  let response
  try {
    response = await fetch(`${API_BASE_URL}${path}`, {
      ...options,
      headers
    })
  } catch (error) {
    const connectionError = new Error(
      `Não foi possível conectar à API (${API_BASE_URL}). Verifique o servidor e o CORS.`
    )
    connectionError.cause = error
    connectionError.status = 0
    throw connectionError
  }

  const payload = await response.json().catch(() => ({
    success: false,
    message: 'Resposta inválida do servidor.'
  }))

  if (response.status === 401) {
    clearToken()
  }

  if (!response.ok) {
    const error = new Error(
      firstValidationError(payload) ||
        payload.message ||
        'Não foi possível completar a solicitação.'
    )
    error.status = response.status
    error.payload = payload
    throw error
  }

  return payload
}

export async function requestForm(path, formData, options = {}) {
  const headers = {
    Accept: 'application/json',
    ...options.headers
  }

  const token = getToken()
  if (token) {
    headers.Authorization = `Bearer ${token}`
  }

  let response
  try {
    response = await fetch(`${API_BASE_URL}${path}`, {
      ...options,
      headers,
      body: formData
    })
  } catch (error) {
    const connectionError = new Error(
      `Não foi possível conectar à API (${API_BASE_URL}). Verifique o servidor e o CORS.`
    )
    connectionError.cause = error
    connectionError.status = 0
    throw connectionError
  }

  const payload = await response.json().catch(() => ({
    success: false,
    message: 'Resposta inválida do servidor.'
  }))

  if (response.status === 401) {
    clearToken()
  }

  if (!response.ok) {
    const error = new Error(
      firstValidationError(payload) ||
        payload.message ||
        'Não foi possível completar a solicitação.'
    )
    error.status = response.status
    error.payload = payload
    throw error
  }

  return payload
}

function firstValidationError(payload) {
  const errors = payload?.errors
  if (!errors || typeof errors !== 'object') return ''

  const first = Object.values(errors)[0]
  return Array.isArray(first) ? first[0] : first
}

export function publicQuoteRequest(data) {
  return request('/public/quote-request', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export async function login(credentials) {
  const payload = await request('/auth/login', {
    method: 'POST',
    body: JSON.stringify(credentials)
  })

  if (payload.token) {
    setToken(payload.token)
  }
  if (payload.user) {
    setUser(payload.user)
  }

  return payload
}

export async function logout() {
  try {
    if (isAuthenticated()) {
      await request('/auth/logout', { method: 'POST' })
    }
  } finally {
    clearToken()
  }
}

export function me() {
  return request('/auth/me')
}

export function dashboard() {
  return request('/dashboard')
}

export function reports(params = {}) {
  return request(withQuery('/reports', params))
}

export function listUsers(params = {}) {
  return request(withQuery('/users', params))
}

export function createUser(data) {
  return request('/users', { method: 'POST', body: JSON.stringify(data) })
}

export function updateUser(id, data) {
  return request(`/users/${id}`, { method: 'PUT', body: JSON.stringify(data) })
}

export function deleteUser(id) {
  return request(`/users/${id}`, { method: 'DELETE' })
}

export function resetUserPassword(id, password) {
  return request(`/users/${id}/reset-password`, {
    method: 'POST',
    body: JSON.stringify({ password })
  })
}

export function changeUserStatus(id, status) {
  return request(`/users/${id}/status`, {
    method: 'PATCH',
    body: JSON.stringify({ status })
  })
}

export function blockUser(id, reason = '') {
  return request(`/users/${id}/block`, {
    method: 'POST',
    body: JSON.stringify({ reason })
  })
}

export function unblockUser(id) {
  return request(`/users/${id}/unblock`, { method: 'POST' })
}

export function listSecurityEvents(params = {}) {
  return request(withQuery('/security-events', params))
}

export function listPermissions(params = {}) {
  return request(withQuery('/permissions', params))
}

export function createPermission(data) {
  return request('/permissions', { method: 'POST', body: JSON.stringify(data) })
}

export function updatePermission(id, data) {
  return request(`/permissions/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function listUserSessions(params = {}) {
  return request(withQuery('/user-sessions', params))
}

export function revokeUserSession(id) {
  return request(`/user-sessions/${id}/revoke`, { method: 'POST' })
}

export function listPrivacyRequests(params = {}) {
  return request(withQuery('/privacy-requests', params))
}

export function createPrivacyRequest(data) {
  return request('/privacy-requests', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function updatePrivacyRequest(id, data) {
  return request(`/privacy-requests/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function listUserConsents(params = {}) {
  return request(withQuery('/user-consents', params))
}

export function acceptUserConsent(data) {
  return request('/user-consents/accept', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function revokeUserConsent(type) {
  return request('/user-consents/revoke', {
    method: 'POST',
    body: JSON.stringify({ type })
  })
}

export function systemHealth() {
  return request('/system/health')
}

export function maintenanceStatus() {
  return request('/maintenance/status')
}

export function clearMaintenanceCache() {
  return request('/maintenance/clear-cache', { method: 'POST' })
}

export function runMaintenanceBackup() {
  return request('/maintenance/run-backup', { method: 'POST' })
}

export function maintenanceLogs() {
  return request('/maintenance/logs')
}

export function listPlans(params = {}) {
  return request(withQuery('/superadmin/plans', params))
}

export function createPlan(data) {
  return request('/superadmin/plans', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function updatePlan(id, data) {
  return request(`/superadmin/plans/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function listSubscriptions(params = {}) {
  return request(withQuery('/superadmin/subscriptions', params))
}

export function listSaasPayments(params = {}) {
  return request(withQuery('/superadmin/saas-payments', params))
}

export function listGlobalSettings(params = {}) {
  return request(withQuery('/superadmin/global-settings', params))
}

export function saveGlobalSetting(data) {
  return request('/superadmin/global-settings', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function listTenantRegistrations(params = {}) {
  return request(withQuery('/superadmin/tenant-registrations', params))
}

export function approveTenantRegistration(id) {
  return request(`/superadmin/tenant-registrations/${id}/approve`, {
    method: 'POST'
  })
}

export function rejectTenantRegistration(id, reason = '') {
  return request(`/superadmin/tenant-registrations/${id}/reject`, {
    method: 'POST',
    body: JSON.stringify({ reason })
  })
}

export function createTenantCheckout(id) {
  return request(`/superadmin/tenant-registrations/${id}/create-checkout`, {
    method: 'POST'
  })
}

export function listClients(params = {}) {
  return request(withQuery('/clients', params))
}

export function createClient(data) {
  return request('/clients', { method: 'POST', body: JSON.stringify(data) })
}

export function updateClient(id, data) {
  return request(`/clients/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function deleteClient(id) {
  return request(`/clients/${id}`, { method: 'DELETE' })
}

export function listSupportTickets(params = {}) {
  return request(withQuery('/support-tickets', params))
}

export function createSupportTicket(data) {
  return request('/support-tickets', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function updateSupportTicket(id, data) {
  return request(`/support-tickets/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function addTicketMessage(id, data) {
  if (data instanceof FormData) {
    return requestForm(`/support-tickets/${id}/messages`, data, {
      method: 'POST'
    })
  }

  return request(`/support-tickets/${id}/messages`, {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function uploadTicketAttachment(id, data) {
  return requestForm(`/support-tickets/${id}/attachments`, data, {
    method: 'POST'
  })
}

export function downloadTicketAttachment(id) {
  return `${API_BASE_URL}/support-ticket-attachments/${id}/download`
}

export function listInvoices(params = {}) {
  return request(withQuery('/invoices', params))
}

export function generateRecurringInvoices() {
  return request('/invoices/generate-recurring', { method: 'POST' })
}

export function createInvoice(data) {
  return request('/invoices', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function updateInvoice(id, data) {
  return request(`/invoices/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function markInvoiceAsPaid(id, data = {}) {
  return request(`/invoices/${id}/mark-as-paid`, {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function cancelInvoice(id) {
  return request(`/invoices/${id}/cancel`, { method: 'POST' })
}

export function listPayments(params = {}) {
  return request(withQuery('/payments', params))
}

export function listRecurringServices(params = {}) {
  return request(withQuery('/recurring-services', params))
}

export function createRecurringService(data) {
  return request('/recurring-services', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function updateRecurringService(id, data) {
  return request(`/recurring-services/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function deleteRecurringService(id) {
  return request(`/recurring-services/${id}`, { method: 'DELETE' })
}

export function createPayment(data) {
  return request('/payments', { method: 'POST', body: JSON.stringify(data) })
}

export function listEmployees(params = {}) {
  return request(withQuery('/employees', params))
}

export function createEmployee(data) {
  return request('/employees', { method: 'POST', body: JSON.stringify(data) })
}

export function updateEmployee(id, data) {
  return request(`/employees/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function deleteEmployee(id) {
  return request(`/employees/${id}`, { method: 'DELETE' })
}

export function listEmployeeTasks(params = {}) {
  return request(withQuery('/employee-tasks', params))
}

export function createEmployeeTask(data) {
  return request('/employee-tasks', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function updateEmployeeTask(id, data) {
  return request(`/employee-tasks/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function listServiceProjects(params = {}) {
  return request(withQuery('/service-projects', params))
}

export function createServiceProject(data) {
  return request('/service-projects', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function updateServiceProject(id, data) {
  return request(`/service-projects/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function deleteServiceProject(id) {
  return request(`/service-projects/${id}`, { method: 'DELETE' })
}

export function listContracts(params = {}) {
  return request(withQuery('/contracts', params))
}

export function createContract(data) {
  return request('/contracts', { method: 'POST', body: JSON.stringify(data) })
}

export function updateContract(id, data) {
  return request(`/contracts/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function deleteContract(id) {
  return request(`/contracts/${id}`, { method: 'DELETE' })
}

export function renewContract(id, data) {
  return request(`/contracts/${id}/renew`, {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function listAppointments(params = {}) {
  return request(withQuery('/appointments', params))
}

export function createAppointment(data) {
  return request('/appointments', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function updateAppointment(id, data) {
  return request(`/appointments/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function deleteAppointment(id) {
  return request(`/appointments/${id}`, { method: 'DELETE' })
}

export function listServiceOrders(params = {}) {
  return request(withQuery('/service-orders', params))
}

export function createServiceOrder(data) {
  return request('/service-orders', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function updateServiceOrder(id, data) {
  return request(`/service-orders/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function startServiceOrder(id) {
  return request(`/service-orders/${id}/start`, { method: 'POST' })
}

export function finishServiceOrder(id, data = {}) {
  return request(`/service-orders/${id}/finish`, {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function addServiceOrderItem(id, data) {
  return request(`/service-orders/${id}/items`, {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function listClientEquipments(params = {}) {
  return request(withQuery('/client-equipments', params))
}

export function createClientEquipment(data) {
  return request('/client-equipments', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function updateClientEquipment(id, data) {
  return request(`/client-equipments/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function deleteClientEquipment(id) {
  return request(`/client-equipments/${id}`, { method: 'DELETE' })
}

export function listStockItems(params = {}) {
  return request(withQuery('/stock-items', params))
}

export function createStockItem(data) {
  return request('/stock-items', { method: 'POST', body: JSON.stringify(data) })
}

export function updateStockItem(id, data) {
  return request(`/stock-items/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function deleteStockItem(id) {
  return request(`/stock-items/${id}`, { method: 'DELETE' })
}

export function listStockMovements(params = {}) {
  return request(withQuery('/stock-movements', params))
}

export function createStockMovement(data) {
  return request('/stock-movements', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function operationalReport(type, params = {}) {
  return request(withQuery(`/reports/operational/${type}`, params))
}

export function listDocuments(params = {}) {
  return request(withQuery('/documents', params))
}

export function createDocument(data) {
  return request('/documents', { method: 'POST', body: JSON.stringify(data) })
}

export function deleteDocument(id) {
  return request(`/documents/${id}`, { method: 'DELETE' })
}

export function downloadDocument(id) {
  return `${API_BASE_URL}/documents/${id}/download`
}

export function listNotifications(params = {}) {
  return request(withQuery('/notifications', params))
}

export function unreadNotificationsCount() {
  return request('/notifications/unread-count')
}

export function markNotificationAsRead(id) {
  return request(`/notifications/${id}/read`, { method: 'POST' })
}

export function markAllNotificationsAsRead() {
  return request('/notifications/read-all', { method: 'POST' })
}

export function deleteNotification(id) {
  return request(`/notifications/${id}`, { method: 'DELETE' })
}

export function listSupportSlas(params = {}) {
  return request(withQuery('/support-slas', params))
}

export function createSupportSla(data) {
  return request('/support-slas', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function updateSupportSla(id, data) {
  return request(`/support-slas/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function deleteSupportSla(id) {
  return request(`/support-slas/${id}`, { method: 'DELETE' })
}

export function listKnowledgeArticles(params = {}) {
  return request(withQuery('/knowledge-base-articles', params))
}

export function createKnowledgeArticle(data) {
  return request('/knowledge-base-articles', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function updateKnowledgeArticle(id, data) {
  return request(`/knowledge-base-articles/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function listProposals(params = {}) {
  return request(withQuery('/proposals', params))
}

export function createProposal(data) {
  return request('/proposals', { method: 'POST', body: JSON.stringify(data) })
}

export function updateProposal(id, data) {
  return request(`/proposals/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function approveProposal(id) {
  return request(`/proposals/${id}/approve`, { method: 'POST' })
}

export function rejectProposal(id) {
  return request(`/proposals/${id}/reject`, { method: 'POST' })
}

export function listClientPipeline(params = {}) {
  return request(withQuery('/client-pipeline', params))
}

export function createClientPipeline(data) {
  return request('/client-pipeline', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function updateClientPipeline(id, data) {
  return request(`/client-pipeline/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function listLeads(params = {}) {
  return request(withQuery('/leads', params))
}

export function createLead(data) {
  return request('/leads', { method: 'POST', body: JSON.stringify(data) })
}

export function updateLead(id, data) {
  return request(`/leads/${id}`, { method: 'PUT', body: JSON.stringify(data) })
}

export function convertLeadToClient(id) {
  return request(`/leads/${id}/convert-client`, { method: 'POST' })
}

export function listPublicSupportRequests(params = {}) {
  return request(withQuery('/public-support-requests', params))
}

export function updatePublicSupportRequest(id, data) {
  return request(`/public-support-requests/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function convertPublicSupportRequestToTicket(id) {
  return request(`/public-support-requests/${id}/convert-ticket`, {
    method: 'POST'
  })
}

export function listQuotes(params = {}) {
  return request(withQuery('/quotes', params))
}

export function createQuote(data) {
  return request('/quotes', { method: 'POST', body: JSON.stringify(data) })
}

export function updateQuote(id, data) {
  return request(`/quotes/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function sendQuote(id) {
  return request(`/quotes/${id}/send`, { method: 'POST' })
}

export function approveQuote(id, data = {}) {
  return request(`/quotes/${id}/approve`, {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function rejectQuote(id) {
  return request(`/quotes/${id}/reject`, { method: 'POST' })
}

export function addQuoteItem(id, data) {
  return request(`/quotes/${id}/items`, {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function updateQuoteItem(id, data) {
  return request(`/quote-items/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function deleteQuoteItem(id) {
  return request(`/quote-items/${id}`, { method: 'DELETE' })
}

export function listDigitalAcceptances(params = {}) {
  return request(withQuery('/digital-acceptances', params))
}

export function listJobApplications(params = {}) {
  return request(withQuery('/job-applications', params))
}

export function updateJobApplication(id, data) {
  return request(`/job-applications/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function downloadJobApplicationResume(id) {
  return `${API_BASE_URL}/job-applications/${id}/download-resume`
}

export function listTenants(params = {}) {
  return request(withQuery('/tenants', params))
}

export function createTenant(data) {
  return request('/tenants', { method: 'POST', body: JSON.stringify(data) })
}

export function updateTenant(id, data) {
  return request(`/tenants/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function listInternalNotes(params = {}) {
  return request(withQuery('/internal-notes', params))
}

export function createInternalNote(data) {
  return request('/internal-notes', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function listFinancialCategories(params = {}) {
  return request(withQuery('/financial-categories', params))
}

export function createFinancialCategory(data) {
  return request('/financial-categories', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function listCostCenters(params = {}) {
  return request(withQuery('/cost-centers', params))
}

export function createCostCenter(data) {
  return request('/cost-centers', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function listPaymentMethods(params = {}) {
  return request(withQuery('/payment-methods', params))
}

export function createPaymentMethod(data) {
  return request('/payment-methods', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function listAnnouncements(params = {}) {
  return request(withQuery('/announcements', params))
}

export function createAnnouncement(data) {
  return request('/announcements', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function updateAnnouncement(id, data) {
  return request(`/announcements/${id}`, {
    method: 'PUT',
    body: JSON.stringify(data)
  })
}

export function deleteAnnouncement(id) {
  return request(`/announcements/${id}`, { method: 'DELETE' })
}

export function listAuditLogs(params = {}) {
  return request(withQuery('/audit-logs', params))
}

export function reportExportUrl(type, params = {}) {
  return `${API_BASE_URL}${withQuery(`/reports/${type}`, params)}`
}

export async function exportReport(type, params = {}) {
  const headers = { Accept: 'text/csv' }
  const token = getToken()
  if (token) headers.Authorization = `Bearer ${token}`

  const response = await fetch(
    `${API_BASE_URL}${withQuery(`/reports/${type}`, params)}`,
    {
      headers
    }
  )

  if (!response.ok) {
    throw new Error('Não foi possível exportar o relatório.')
  }

  const blob = await response.blob()
  const url = window.URL.createObjectURL(blob)
  const link = document.createElement('a')
  link.href = url
  link.download = `${type}.csv`
  link.click()
  window.URL.revokeObjectURL(url)
}

export function forgotPassword(data) {
  return request('/auth/forgot-password', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function resetPassword(data) {
  return request('/auth/reset-password', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function getProfile() {
  return request('/profile')
}

export function updateProfile(data) {
  return request('/profile', { method: 'PUT', body: JSON.stringify(data) })
}

export function changePassword(data) {
  return request('/profile/change-password', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function listSettings(params = {}) {
  return request(withQuery('/settings', params))
}

export function updateSettings(settings) {
  return request('/settings', {
    method: 'PUT',
    body: JSON.stringify({ settings })
  })
}

export function approveHrPolicy(notes = '') {
  return request('/settings/hr/approve', {
    method: 'POST',
    body: JSON.stringify({ notes })
  })
}

export function getCompanySettings() {
  return request('/settings/company')
}

export function updateCompanySettings(data) {
  if (data instanceof FormData) {
    return requestForm('/settings/company', data, { method: 'POST' })
  }

  return request('/settings/company', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function testEmail(data) {
  return request('/settings/test-email', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function listBackups(params = {}) {
  return request(withQuery('/backups', params))
}

export function runBackup(data = {}) {
  return request('/backups/run', {
    method: 'POST',
    body: JSON.stringify(data)
  })
}

export function downloadBackup(id) {
  return `${API_BASE_URL}/backups/${id}/download`
}

function listResource(path, params = {}) {
  return request(withQuery(path, params))
}

function createResource(path, data) {
  return request(path, { method: 'POST', body: JSON.stringify(data) })
}

function updateResource(path, id, data) {
  return request(`${path}/${id}`, { method: 'PUT', body: JSON.stringify(data) })
}

export const listDocumentTemplates = params =>
  listResource('/document-templates', params)
export const createDocumentTemplate = data =>
  createResource('/document-templates', data)
export const updateDocumentTemplate = (id, data) =>
  updateResource('/document-templates', id, data)
export const deleteDocumentTemplate = id =>
  request(`/document-templates/${id}`, { method: 'DELETE' })

export const listEmailLogs = params => listResource('/email-logs', params)
export const listReminderLogs = params => listResource('/reminder-logs', params)
export const runReminders = () => request('/reminders/run', { method: 'POST' })
export const listClientMessages = params =>
  listResource('/client-messages', params)
export const createClientMessage = data =>
  createResource('/client-messages', data)
export const updateClientMessage = (id, data) =>
  updateResource('/client-messages', id, data)

export const listWhatsappMessages = params =>
  listResource('/whatsapp-messages', params)
export const sendWhatsappMessage = data =>
  createResource('/whatsapp-messages/send', data)
export const listSupportQueue = params => listResource('/support-queue', params)
export const startSupportQueue = id =>
  request(`/support-queue/${id}/start`, { method: 'POST' })
export const finishSupportQueue = id =>
  request(`/support-queue/${id}/finish`, { method: 'POST' })
export const listAutomationRules = params =>
  listResource('/automation-rules', params)
export const createAutomationRule = data =>
  createResource('/automation-rules', data)
export const updateAutomationRule = (id, data) =>
  updateResource('/automation-rules', id, data)
export const deleteAutomationRule = id =>
  request(`/automation-rules/${id}`, { method: 'DELETE' })
export const listAutomationLogs = params =>
  listResource('/automation-logs', params)
export const productivityDashboard = params =>
  listResource('/productivity-dashboard', params)
export const listServiceRatings = params =>
  listResource('/service-ratings', params)
export const createServiceRating = data =>
  createResource('/service-ratings', data)

export const listCashFlows = params => listResource('/cash-flows', params)
export const createCashFlow = data => createResource('/cash-flows', data)
export const updateCashFlow = (id, data) =>
  updateResource('/cash-flows', id, data)
export const listExpenses = params => listResource('/expenses', params)
export const createExpense = data => createResource('/expenses', data)
export const updateExpense = (id, data) => updateResource('/expenses', id, data)
export const markExpensePaid = id =>
  request(`/expenses/${id}/mark-paid`, { method: 'POST' })
export const listCommissions = params => listResource('/commissions', params)
export const createCommission = data => createResource('/commissions', data)
export const updateCommission = (id, data) =>
  updateResource('/commissions', id, data)
export const approveCommission = id =>
  request(`/commissions/${id}/approve`, { method: 'POST' })
export const markCommissionPaid = id =>
  request(`/commissions/${id}/mark-paid`, { method: 'POST' })
export const listGoals = params => listResource('/goals', params)
export const createGoal = data => createResource('/goals', data)
export const updateGoal = (id, data) => updateResource('/goals', id, data)
export const businessIntelligence = params =>
  listResource('/business-intelligence', params)
export const dreReport = params => listResource('/dre', params)

export const hrDashboard = params => listResource('/hr-dashboard', params)
export const listTimeEntries = params => listResource('/time-entries', params)
export const createTimeEntry = data => createResource('/time-entries', data)
export const listWorkShifts = params => listResource('/work-shifts', params)
export const createWorkShift = data => createResource('/work-shifts', data)
export const updateWorkShift = (id, data) =>
  updateResource('/work-shifts', id, data)
export const listVacations = params => listResource('/vacations', params)
export const createVacation = data => createResource('/vacations', data)
export const updateVacation = (id, data) =>
  updateResource('/vacations', id, data)
export const approveVacation = id =>
  request(`/vacations/${id}/approve`, { method: 'POST' })
export const rejectVacation = id =>
  request(`/vacations/${id}/reject`, { method: 'POST' })
export const listEmployeeBenefits = params =>
  listResource('/employee-benefits', params)
export const createEmployeeBenefit = data =>
  createResource('/employee-benefits', data)
export const updateEmployeeBenefit = (id, data) =>
  updateResource('/employee-benefits', id, data)
export const listPayrolls = params => listResource('/payrolls', params)
export const createPayroll = data => createResource('/payrolls', data)
export const updatePayroll = (id, data) => updateResource('/payrolls', id, data)
export const approvePayroll = id =>
  request(`/payrolls/${id}/approve`, { method: 'POST' })
export const markPayrollPaid = id =>
  request(`/payrolls/${id}/mark-paid`, { method: 'POST' })
export const listEmployeeOnboardings = params =>
  listResource('/employee-onboardings', params)
export const createEmployeeOnboarding = data =>
  createResource('/employee-onboardings', data)
export const listEmployeeOffboardings = params =>
  listResource('/employee-offboardings', params)
export const createEmployeeOffboarding = data =>
  createResource('/employee-offboardings', data)
export const listEmployeeDocuments = params =>
  listResource('/employee-documents', params)
export const createEmployeeDocument = data =>
  createResource('/employee-documents', data)

export const generatedDocumentDownloadUrl = id =>
  `${API_BASE_URL}/generated-documents/${id}/download`
export const generateContractPdf = id => request(`/contracts/${id}/pdf`)
export const generateProposalPdf = id => request(`/proposals/${id}/pdf`)
export const generateQuotePdf = id => request(`/quotes/${id}/pdf`)
export const generateInvoicePdf = id => request(`/invoices/${id}/pdf`)
export const generateServiceOrderPdf = id =>
  request(`/service-orders/${id}/pdf`)

export async function downloadSiteAnalytics(query) {
  const response = await fetch(
    `${API_BASE_URL}/admin/site-analytics/export?${query}`,
    {
      headers: { Authorization: `Bearer ${getToken()}`, Accept: 'text/csv' }
    }
  )
  if (!response.ok) throw new Error('Não foi possível exportar o relatório.')
  const url = URL.createObjectURL(await response.blob())
  const link = document.createElement('a')
  link.href = url
  link.download = 'site-analytics.csv'
  link.click()
  setTimeout(() => URL.revokeObjectURL(url), 1000)
}
