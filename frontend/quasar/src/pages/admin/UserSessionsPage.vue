<template>
  <ListPage
    area="Segurança"
    title="Sessões Ativas"
    description="Visualização e encerramento de sessões abertas."
    :loader="listUserSessions"
    :columns="columns"
    :remove-action="revokeUserSession"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listUserSessions, revokeUserSession } from '@/services/api.js'

const columns = [
  { name: 'id', label: '#', field: 'id' },
  { name: 'user', label: 'Usuário', field: 'user.name' },
  { name: 'ip_address', label: 'IP', field: 'ip_address' },
  { name: 'device_name', label: 'Dispositivo', field: 'device_name' },
  {
    name: 'last_activity_at',
    label: 'Última atividade',
    field: 'last_activity_at'
  },
  { name: 'revoked_at', label: 'Encerrada em', field: 'revoked_at' }
]
</script>
