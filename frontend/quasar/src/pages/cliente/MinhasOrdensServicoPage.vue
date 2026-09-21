<template>
  <ListPage
    area="Área do Cliente"
    title="Minhas Ordens de Serviço"
    :loader="listServiceOrders"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listServiceOrders } from '@/services/api.js'

const columns = [
  { name: 'number', label: 'Número', field: 'number' },
  { name: 'title', label: 'Título', field: 'title' },
  { name: 'employee', label: 'Responsável', field: 'employee.name' },
  { name: 'equipment', label: 'Equipamento', field: 'equipment.name' },
  { name: 'scheduled_at', label: 'Agendada', field: 'scheduled_at' },
  { name: 'status', label: 'Status', field: 'status' }
]
</script>
