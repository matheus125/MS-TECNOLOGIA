<template>
  <ListPage
    area="Área do Cliente"
    title="Minhas faturas"
    :loader="listInvoices"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listInvoices } from '@/services/api.js'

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
</script>
