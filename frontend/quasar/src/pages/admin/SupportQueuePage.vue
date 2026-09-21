<template>
  <ListPage
    area="Área Administrativa"
    title="Fila de atendimento"
    :loader="listSupportQueue"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listSupportQueue } from '@/services/api.js'

const columns = [
  { name: 'ticket_id', label: 'Chamado', field: 'ticket_id' },
  { name: 'priority', label: 'Prioridade', field: 'priority' },
  { name: 'status', label: 'Status', field: 'status' },
  { name: 'position', label: 'Posição', field: 'position' },
  { name: 'entered_at', label: 'Entrada', field: 'entered_at' }
]
</script>
