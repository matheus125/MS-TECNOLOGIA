<template>
  <ListPage
    area="Área Financeira"
    title="Fluxo de caixa"
    :loader="listCashFlows"
    :columns="columns"
    :fields="fields"
    :create-action="createCashFlow"
    :update-action="updateCashFlow"
    :default-values="{ type: 'income', status: 'pending' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createCashFlow,
  listCashFlows,
  updateCashFlow
} from '@/services/api.js'

const columns = [
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'description', label: 'Descrição', field: 'description' },
  { name: 'amount', label: 'Valor', field: 'amount' },
  { name: 'flow_date', label: 'Data', field: 'flow_date' },
  { name: 'status', label: 'Status', field: 'status' }
]
const fields = [
  {
    name: 'type',
    label: 'Tipo',
    type: 'select',
    options: [
      { label: 'Entrada', value: 'income' },
      { label: 'Saída', value: 'expense' }
    ]
  },
  { name: 'description', label: 'Descrição', required: true },
  { name: 'amount', label: 'Valor', type: 'money', required: true },
  { name: 'flow_date', label: 'Data', type: 'date', required: true },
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
    name: 'payment_method_id',
    label: 'Forma de pagamento',
    type: 'number',
    omitWhenEmpty: true
  },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: ['pending', 'paid', 'cancelled'].map(value => ({
      label: value,
      value
    }))
  }
]
</script>
