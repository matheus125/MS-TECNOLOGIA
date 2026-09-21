<template>
  <ListPage
    area="Segurança"
    title="Eventos de Segurança"
    description="Eventos críticos, tentativas de login, bloqueios e ações sensíveis."
    :loader="listSecurityEvents"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listSecurityEvents } from '@/services/api.js'

const columns = [
  { name: 'created_at', label: 'Data', field: 'created_at' },
  { name: 'severity', label: 'Severidade', field: 'severity' },
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'user', label: 'Usuário', field: 'user.name' },
  { name: 'ip_address', label: 'IP', field: 'ip_address' },
  { name: 'description', label: 'Descrição', field: 'description' }
]
</script>
