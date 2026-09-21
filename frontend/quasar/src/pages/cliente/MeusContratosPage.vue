<template>
  <ListPage
    area="Área do Cliente"
    title="Meus contratos"
    :loader="listContracts"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listContracts } from '@/services/api.js'

const columns = [
  { name: 'contract_number', label: 'Número', field: 'contract_number' },
  { name: 'title', label: 'Título', field: 'title' },
  { name: 'start_date', label: 'Início', field: 'start_date' },
  { name: 'end_date', label: 'Fim', field: 'end_date' },
  { name: 'status', label: 'Status', field: 'status' }
]
</script>
