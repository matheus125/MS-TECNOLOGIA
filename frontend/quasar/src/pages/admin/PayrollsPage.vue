<template>
  <ListPage
    area="Área Administrativa"
    title="Folha simplificada"
    :loader="listPayrolls"
    :columns="columns"
    :fields="fields"
    :create-action="createPayroll"
    :update-action="updatePayroll"
    :default-values="{ status: 'draft', discounts_total: 0, overtime_total: 0 }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { createPayroll, listPayrolls, updatePayroll } from '@/services/api.js'

const columns = [
  { name: 'employee_id', label: 'Funcionário', field: 'employee_id' },
  { name: 'reference_month', label: 'Referência', field: 'reference_month' },
  { name: 'net_salary', label: 'Líquido', field: 'net_salary' },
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
    name: 'reference_month',
    label: 'Referência',
    type: 'date',
    required: true
  },
  { name: 'base_salary', label: 'Salário base', type: 'money', required: true },
  {
    name: 'benefits_total',
    label: 'Benefícios',
    type: 'money',
    omitWhenEmpty: true
  },
  { name: 'discounts_total', label: 'Descontos', type: 'money' },
  { name: 'overtime_total', label: 'Horas extras', type: 'money' },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: ['draft', 'approved', 'paid', 'cancelled'].map(value => ({
      label: value,
      value
    }))
  }
]
</script>
