import { request } from './api.js'

export function list(params = {}) {
  const query = new URLSearchParams()

  Object.entries(params).forEach(([key, value]) => {
    if (value !== undefined && value !== null && value !== '') {
      query.set(key, value)
    }
  })

  return request(`/notifications${query.toString() ? `?${query}` : ''}`)
}

export function unreadCount() {
  return request('/notifications/unread-count')
}

export function markAsRead(id) {
  return request(`/notifications/${id}/read`, { method: 'POST' })
}

export function markAllAsRead() {
  return request('/notifications/read-all', { method: 'POST' })
}

export function deleteNotification(id) {
  return request(`/notifications/${id}`, { method: 'DELETE' })
}
