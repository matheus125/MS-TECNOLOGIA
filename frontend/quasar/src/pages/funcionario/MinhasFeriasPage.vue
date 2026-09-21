<template>
  <ListPage
    area="Área de Funcionários"
    title="Minhas férias"
    :loader="listVacations"
    :columns="columns"
    :fields="fields"
    :create-action="createVacation"
    :default-values="{ status: 'requested' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { createVacation, listVacations } from '@/services/api.js'

const columns = [
  { name: 'start_date', label: 'Início', field: 'start_date' },
  { name: 'end_date', label: 'Fim', field: 'end_date' },
  { name: 'days', label: 'Dias', field: 'days' },
  { name: 'status', label: 'Status', field: 'status' }
]
const fields = [
  {
    name: 'employee_id',
    label: 'ID funcionário',
    type: 'number',
    required: true
  },
  { name: 'start_date', label: 'Início', type: 'date', required: true },
  { name: 'end_date', label: 'Fim', type: 'date', required: true },
  { name: 'days', label: 'Dias', type: 'number' },
  { name: 'notes', label: 'Observações', type: 'textarea', fullWidth: true }
]
</script>
