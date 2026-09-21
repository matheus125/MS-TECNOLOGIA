<template>
  <ListPage
    area="Área do Cliente"
    title="Minhas cobranças"
    :loader="listInvoices"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listInvoices } from '@/services/api.js'

const columns = [
  { name: 'number', label: 'Número', field: 'number' },
  { name: 'description', label: 'Descrição', field: 'description' },
  { name: 'amount', label: 'Valor', field: 'amount' },
  { name: 'due_date', label: 'Vencimento', field: 'due_date' },
  { name: 'status', label: 'Status', field: 'status' }
]
</script>
