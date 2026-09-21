<template>
  <ListPage
    area="Área Financeira"
    title="Contas a receber"
    :loader="listInvoices"
    :columns="columns"
    :fields="fields"
    :create-action="createInvoice"
    :update-action="updateInvoice"
    :remove-action="cancelInvoice"
    :default-values="{ status: 'pending' }"
    :lookup-loaders="{ clients: listClients }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  cancelInvoice,
  createInvoice,
  listClients,
  listInvoices,
  updateInvoice
} from '@/services/api.js'

const columns = [
  { name: 'number', label: 'Número', field: 'number', align: 'left' },
  {
    name: 'description',
    label: 'Descrição',
    field: 'description',
    align: 'left'
  },
  { name: 'amount', label: 'Valor', field: 'amount', align: 'left' },
  { name: 'due_date', label: 'Vencimento', field: 'due_date', align: 'left' },
  { name: 'status', label: 'Status', field: 'status', align: 'left' }
]

const fields = [
  {
    name: 'client_id',
    label: 'Cliente',
    type: 'lookup',
    lookup: 'clients',
    required: true
  },
  { name: 'number', label: 'Número', required: true },
  { name: 'description', label: 'Descrição', required: true, fullWidth: true },
  {
    name: 'amount',
    label: 'Valor',
    type: 'money',
    prefix: 'R$ ',
    required: true
  },
  { name: 'due_date', label: 'Vencimento', type: 'date' },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Pendente', value: 'pending' },
      { label: 'Paga', value: 'paid' },
      { label: 'Vencida', value: 'overdue' },
      { label: 'Cancelada', value: 'cancelled' }
    ]
  }
]
</script>
