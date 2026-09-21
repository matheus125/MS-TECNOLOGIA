<template>
  <ListPage
    area="Área do Cliente"
    title="Meus Orçamentos"
    :loader="listQuotes"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listQuotes } from '@/services/api.js'

const columns = [
  { name: 'quote_number', label: 'Número', field: 'quote_number' },
  { name: 'title', label: 'Título', field: 'title' },
  { name: 'subtotal', label: 'Subtotal', field: 'subtotal' },
  { name: 'discount', label: 'Desconto', field: 'discount' },
  { name: 'total', label: 'Total', field: 'total' },
  { name: 'status', label: 'Status', field: 'status' }
]
</script>
