<template>
  <ListPage
    area="Área Administrativa"
    title="Escalas e jornadas"
    :loader="listWorkShifts"
    :columns="columns"
    :fields="fields"
    :create-action="createWorkShift"
    :update-action="updateWorkShift"
    :default-values="{ status: 'active', break_minutes: 60 }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createWorkShift,
  listWorkShifts,
  updateWorkShift
} from '@/services/api.js'

const columns = [
  { name: 'employee_id', label: 'Funcionário', field: 'employee_id' },
  { name: 'title', label: 'Jornada', field: 'title' },
  { name: 'start_time', label: 'Entrada', field: 'start_time' },
  { name: 'end_time', label: 'Saída', field: 'end_time' },
  { name: 'status', label: 'Status', field: 'status' }
]
const fields = [
  {
    name: 'employee_id',
    label: 'ID funcionário',
    type: 'number',
    required: true
  },
  { name: 'title', label: 'Título', required: true },
  { name: 'start_time', label: 'Entrada', required: true },
  { name: 'end_time', label: 'Saída', required: true },
  { name: 'break_minutes', label: 'Intervalo em minutos', type: 'number' },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Ativa', value: 'active' },
      { label: 'Inativa', value: 'inactive' }
    ]
  }
]
</script>
