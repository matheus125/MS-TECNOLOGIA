<template>
  <ListPage
    area="Área de Funcionários"
    title="Meu ponto"
    :loader="listTimeEntries"
    :columns="columns"
    :fields="fields"
    :create-action="createTimeEntry"
    :default-values="{ type: 'check_in', source: 'web' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { createTimeEntry, listTimeEntries } from '@/services/api.js'

const columns = [
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'entry_at', label: 'Horário', field: 'entry_at' },
  { name: 'source', label: 'Origem', field: 'source' }
]
const fields = [
  {
    name: 'employee_id',
    label: 'ID funcionário',
    type: 'number',
    required: true
  },
  {
    name: 'type',
    label: 'Tipo',
    type: 'select',
    options: ['check_in', 'break_start', 'break_end', 'check_out'].map(
      value => ({ label: value, value })
    )
  },
  { name: 'location', label: 'Localização', omitWhenEmpty: true }
]
</script>
