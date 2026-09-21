<template>
  <ListPage
    area="Área Administrativa"
    title="Onboarding"
    :loader="listEmployeeOnboardings"
    :columns="columns"
    :fields="fields"
    :create-action="createEmployeeOnboarding"
    :default-values="{ status: 'pending' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createEmployeeOnboarding,
  listEmployeeOnboardings
} from '@/services/api.js'

const columns = [
  { name: 'employee_id', label: 'Funcionário', field: 'employee_id' },
  { name: 'status', label: 'Status', field: 'status' },
  { name: 'started_at', label: 'Início', field: 'started_at' },
  { name: 'finished_at', label: 'Fim', field: 'finished_at' }
]
const fields = [
  {
    name: 'employee_id',
    label: 'ID funcionário',
    type: 'number',
    required: true
  },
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
