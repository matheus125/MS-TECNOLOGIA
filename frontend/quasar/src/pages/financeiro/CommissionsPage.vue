<template>
  <ListPage
    area="Área Financeira"
    title="Comissões"
    :loader="listCommissions"
    :columns="columns"
    :fields="fields"
    :create-action="createCommission"
    :update-action="updateCommission"
    :default-values="{ status: 'pending', percentage: 0 }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createCommission,
  listCommissions,
  updateCommission
} from '@/services/api.js'

const columns = [
  { name: 'employee_id', label: 'Funcionário', field: 'employee_id' },
  { name: 'description', label: 'Descrição', field: 'description' },
  { name: 'commission_value', label: 'Comissão', field: 'commission_value' },
  { name: 'status', label: 'Status', field: 'status' }
]
const fields = [
  {
    name: 'employee_id',
    label: 'ID funcionário',
    type: 'number',
    required: true
  },
  { name: 'description', label: 'Descrição', required: true },
  { name: 'base_value', label: 'Base', type: 'money', required: true },
  { name: 'percentage', label: 'Percentual', type: 'number', required: true },
  {
    name: 'commission_value',
    label: 'Valor comissão',
    type: 'money',
    omitWhenEmpty: true
  },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: ['pending', 'approved', 'paid', 'cancelled'].map(value => ({
      label: value,
      value
    }))
  }
]
</script>
