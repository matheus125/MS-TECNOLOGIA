<template>
  <ListPage
    area="Área Administrativa"
    title="Auditoria"
    description="Registro somente leitura de ações importantes do sistema."
    :loader="listAuditLogs"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listAuditLogs } from '@/services/api.js'

const columns = [
  { name: 'created_at', label: 'Data', field: 'created_at' },
  { name: 'user', label: 'Usuário', field: 'user.name' },
  { name: 'module', label: 'Módulo', field: 'module' },
  { name: 'action', label: 'Ação', field: 'action' },
  { name: 'description', label: 'Descrição', field: 'description' }
]
</script>
