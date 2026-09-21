<template>
  <ListPage
    area="Área Financeira"
    title="Despesas"
    :loader="listExpenses"
    :columns="columns"
    :fields="fields"
    :create-action="createExpense"
    :update-action="updateExpense"
    :default-values="{ status: 'pending' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { createExpense, listExpenses, updateExpense } from '@/services/api.js'

const columns = [
  { name: 'supplier_name', label: 'Fornecedor', field: 'supplier_name' },
  { name: 'description', label: 'Descrição', field: 'description' },
  { name: 'amount', label: 'Valor', field: 'amount' },
  { name: 'due_date', label: 'Vencimento', field: 'due_date' },
  { name: 'status', label: 'Status', field: 'status' }
]
const fields = [
  { name: 'supplier_name', label: 'Fornecedor' },
  { name: 'description', label: 'Descrição', required: true },
  { name: 'amount', label: 'Valor', type: 'money', required: true },
  { name: 'due_date', label: 'Vencimento', type: 'date', required: true },
  {
    name: 'category_id',
    label: 'Categoria',
    type: 'number',
    omitWhenEmpty: true
  },
  {
    name: 'cost_center_id',
    label: 'Centro de custo',
    type: 'number',
    omitWhenEmpty: true
  },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: ['pending', 'paid', 'overdue', 'cancelled'].map(value => ({
      label: value,
      value
    }))
  }
]
</script>
