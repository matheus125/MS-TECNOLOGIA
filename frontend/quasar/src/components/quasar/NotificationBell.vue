<template>
  <q-btn flat round dense icon="notifications" aria-label="Notificações">
    <q-badge v-if="count" color="red" floating>
      {{ count > 99 ? '99+' : count }}
    </q-badge>

    <q-menu
      anchor="bottom right"
      self="top right"
      class="notification-menu"
      @before-show="refresh"
    >
      <q-list class="notification-list">
        <q-item-label header class="row items-center justify-between">
          <span>Notificações</span>
          <q-btn
            v-if="count"
            dense
            flat
            size="sm"
            icon="done_all"
            label="Ler todas"
            @click.stop="markAll"
          />
        </q-item-label>

        <q-separator />

        <q-item v-if="loading">
          <q-item-section avatar>
            <q-spinner color="primary" size="sm" />
          </q-item-section>
          <q-item-section>Carregando notificações...</q-item-section>
        </q-item>

        <q-item v-else-if="!notifications.length">
          <q-item-section avatar>
            <q-icon name="notifications_none" color="grey-6" />
          </q-item-section>
          <q-item-section>Nenhuma notificação recente.</q-item-section>
        </q-item>

        <q-item
          v-for="notification in notifications"
          v-else
          :key="notification.id"
          clickable
          :class="{ 'notification-unread': !notification.read_at }"
          @click="openNotification(notification)"
        >
          <q-item-section avatar>
            <q-icon
              :name="iconFor(notification.type)"
              :color="colorFor(notification.type)"
            />
          </q-item-section>

          <q-item-section>
            <q-item-label>{{ notification.title }}</q-item-label>
            <q-item-label caption lines="2">
              {{ notification.message }}
            </q-item-label>
            <q-item-label caption>
              {{ formatDate(notification.created_at) }}
            </q-item-label>
          </q-item-section>

          <q-item-section side>
            <div class="row no-wrap items-center">
              <q-btn
                v-if="!notification.read_at"
                flat
                dense
                round
                size="sm"
                icon="mark_email_read"
                aria-label="Marcar como lida"
                @click.stop="markOne(notification)"
              />
              <q-btn
                flat
                dense
                round
                size="sm"
                icon="close"
                aria-label="Remover notificação"
                @click.stop="removeOne(notification)"
              />
            </div>
          </q-item-section>
        </q-item>
      </q-list>
    </q-menu>
  </q-btn>
</template>

<script setup>
import { onMounted, onUnmounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import {
  deleteNotification,
  list,
  markAllAsRead,
  markAsRead,
  unreadCount
} from '@/services/notificationService.js'

const router = useRouter()
const notifications = ref([])
const count = ref(0)
const loading = ref(false)
let timer = null

onMounted(() => {
  refresh()
  timer = window.setInterval(refresh, 60000)
})

onUnmounted(() => {
  if (timer) window.clearInterval(timer)
})

async function refresh() {
  await Promise.all([loadCount(), loadNotifications()])
}

async function loadCount() {
  try {
    const response = await unreadCount()
    count.value = response.data?.count || 0
  } catch {
    count.value = 0
  }
}

async function loadNotifications() {
  loading.value = true
  try {
    const response = await list({ per_page: 8 })
    notifications.value = response.data?.data || []
  } catch {
    notifications.value = []
  } finally {
    loading.value = false
  }
}

async function markOne(notification) {
  await markAsRead(notification.id)
  notification.read_at = new Date().toISOString()
  await loadCount()
}

async function markAll() {
  await markAllAsRead()
  await refresh()
}

async function removeOne(notification) {
  await deleteNotification(notification.id)
  notifications.value = notifications.value.filter(
    item => item.id !== notification.id
  )
  await loadCount()
}

async function openNotification(notification) {
  if (!notification.read_at) {
    await markOne(notification)
  }

  const target = targetFor(notification)
  if (target) {
    await router.push(target)
  }
}

function targetFor(notification) {
  const id = notification.related_id

  const moduleRoutes = {
    support_tickets: id ? `/detalhes/chamados/${id}` : '/suporte/chamados',
    invoices: id ? `/detalhes/faturas/${id}` : '/financeiro/faturas',
    contracts: id ? `/detalhes/contratos/${id}` : '/admin/contratos',
    employee_tasks: '/funcionario/tarefas',
    service_orders: '/suporte/ordens-servico',
    documents: '/cliente/documentos',
    proposals: id ? `/detalhes/propostas/${id}` : '/cliente/propostas',
    quotes: id ? `/cliente/orcamentos/${id}` : '/cliente/orcamentos',
    appointments: '/funcionario/agenda',
    backups: '/admin/backups',
    users: '/admin/usuarios'
  }

  return moduleRoutes[notification.module] || null
}

function iconFor(type) {
  return (
    {
      success: 'check_circle',
      warning: 'warning',
      error: 'error',
      financial: 'payments',
      support: 'support_agent',
      contract: 'description',
      task: 'task_alt',
      system: 'settings',
      security: 'shield'
    }[type] || 'info'
  )
}

function colorFor(type) {
  return (
    {
      success: 'positive',
      warning: 'warning',
      error: 'negative',
      financial: 'primary',
      support: 'primary',
      contract: 'primary',
      task: 'primary',
      system: 'grey-8',
      security: 'red'
    }[type] || 'primary'
  )
}

function formatDate(value) {
  if (!value) return ''

  return new Intl.DateTimeFormat('pt-BR', {
    day: '2-digit',
    month: '2-digit',
    hour: '2-digit',
    minute: '2-digit'
  }).format(new Date(value))
}
</script>

<style scoped>
.notification-list {
  width: min(420px, calc(100vw - 24px));
  max-height: min(620px, calc(100vh - 96px));
  overflow: auto;
}

.notification-unread {
  background: rgba(25, 118, 210, 0.08);
}
</style>
