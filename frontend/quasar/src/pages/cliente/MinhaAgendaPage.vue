<template>
  <ListPage
    area="Área do Cliente"
    title="Minha Agenda"
    :loader="listAppointments"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listAppointments } from '@/services/api.js'

const columns = [
  { name: 'title', label: 'Título', field: 'title' },
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'employee', label: 'Responsável', field: 'employee.name' },
  { name: 'scheduled_at', label: 'Data', field: 'scheduled_at' },
  { name: 'location', label: 'Local', field: 'location' },
  { name: 'status', label: 'Status', field: 'status' }
]
</script>
