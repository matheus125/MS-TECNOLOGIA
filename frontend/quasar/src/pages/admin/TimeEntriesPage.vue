<template>
  <ListPage
    area="Área Administrativa"
    title="Controle de ponto"
    :loader="listTimeEntries"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listTimeEntries } from '@/services/api.js'

const columns = [
  { name: 'employee_id', label: 'Funcionário', field: 'employee_id' },
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'entry_at', label: 'Horário', field: 'entry_at' },
  { name: 'source', label: 'Origem', field: 'source' }
]
</script>
