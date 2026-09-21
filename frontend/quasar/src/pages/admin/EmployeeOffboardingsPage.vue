<template>
  <ListPage
    area="Área Administrativa"
    title="Offboarding"
    :loader="listEmployeeOffboardings"
    :columns="columns"
    :fields="fields"
    :create-action="createEmployeeOffboarding"
    :default-values="{ status: 'pending' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createEmployeeOffboarding,
  listEmployeeOffboardings
} from '@/services/api.js'

const columns = [
  { name: 'employee_id', label: 'Funcionário', field: 'employee_id' },
  { name: 'reason', label: 'Motivo', field: 'reason' },
  { name: 'status', label: 'Status', field: 'status' }
]
const fields = [
  {
    name: 'employee_id',
    label: 'ID funcionário',
    type: 'number',
    required: true
  },
  { name: 'reason', label: 'Motivo' },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: ['pending', 'in_progress', 'completed', 'cancelled'].map(
      value => ({ label: value, value })
    )
  }
]
</script>
