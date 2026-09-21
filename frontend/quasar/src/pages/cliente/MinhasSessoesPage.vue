<template>
  <ListPage
    area="Minha Segurança"
    title="Minhas Sessões"
    description="Sessões abertas com seu usuário."
    :loader="listUserSessions"
    :columns="columns"
    :remove-action="revokeUserSession"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listUserSessions, revokeUserSession } from '@/services/api.js'

const columns = [
  { name: 'device_name', label: 'Dispositivo', field: 'device_name' },
  { name: 'ip_address', label: 'IP', field: 'ip_address' },
  {
    name: 'last_activity_at',
    label: 'Última atividade',
    field: 'last_activity_at'
  },
  { name: 'revoked_at', label: 'Encerrada em', field: 'revoked_at' }
]
</script>
