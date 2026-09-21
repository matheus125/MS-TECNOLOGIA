<template>
  <ListPage
    area="Área Financeira"
    title="Pagamentos"
    :loader="listPayments"
    :columns="columns"
    :fields="fields"
    :create-action="createPayment"
    :default-values="{ status: 'confirmed' }"
    :lookup-loaders="{ clients: listClients, invoices: listInvoices }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createPayment,
  listClients,
  listInvoices,
  listPayments
} from '@/services/api.js'

const columns = [
  { name: 'id', label: 'ID', field: 'id', align: 'left' },
  { name: 'amount', label: 'Valor', field: 'amount', align: 'left' },
  { name: 'payment_date', label: 'Data', field: 'payment_date', align: 'left' },
  {
    name: 'payment_method',
    label: 'Forma',
    field: 'payment_method',
    align: 'left'
  },
  { name: 'status', label: 'Status', field: 'status', align: 'left' }
]

const fields = [
  { name: 'invoice_id', label: 'Fatura', type: 'lookup', lookup: 'invoices' },
  { name: 'client_id', label: 'Cliente', type: 'lookup', lookup: 'clients' },
  {
    name: 'amount',
    label: 'Valor',
    type: 'money',
    prefix: 'R$ ',
    required: true
  },
  { name: 'payment_date', label: 'Data do pagamento', type: 'date' },
  { name: 'payment_method', label: 'Forma de pagamento' },
  { name: 'transaction_code', label: 'Código da transação' },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Confirmado', value: 'confirmed' },
      { label: 'Pendente', value: 'pending' },
      { label: 'Cancelado', value: 'cancelled' }
    ]
  }
]
</script>
