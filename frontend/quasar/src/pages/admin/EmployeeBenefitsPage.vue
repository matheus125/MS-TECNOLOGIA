<template>
  <ListPage
    area="Área Administrativa"
    title="Benefícios"
    :loader="listEmployeeBenefits"
    :columns="columns"
    :fields="fields"
    :create-action="createEmployeeBenefit"
    :update-action="updateEmployeeBenefit"
    :default-values="{ type: 'food', status: 'active' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createEmployeeBenefit,
  listEmployeeBenefits,
  updateEmployeeBenefit
} from '@/services/api.js'

const columns = [
  { name: 'employee_id', label: 'Funcionário', field: 'employee_id' },
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'description', label: 'Descrição', field: 'description' },
  { name: 'amount', label: 'Valor', field: 'amount' },
  { name: 'status', label: 'Status', field: 'status' }
]
const fields = [
  {
    name: 'employee_id',
    label: 'ID funcionário',
    type: 'number',
    required: true
  },
  {
    name: 'type',
    label: 'Tipo',
    type: 'select',
    options: ['food', 'transport', 'health', 'bonus', 'other'].map(value => ({
      label: value,
      value
    }))
  },
  { name: 'description', label: 'Descrição', required: true },
  { name: 'amount', label: 'Valor', type: 'money' },
  { name: 'start_date', label: 'Início', type: 'date', omitWhenEmpty: true },
  { name: 'end_date', label: 'Fim', type: 'date', omitWhenEmpty: true },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: ['active', 'inactive', 'expired'].map(value => ({
      label: value,
      value
    }))
  }
]
</script>
