<template>
  <ListPage
    area="Área Administrativa"
    title="Documentos de funcionários"
    :loader="listEmployeeDocuments"
    :columns="columns"
    :fields="fields"
    :create-action="createEmployeeDocument"
    :default-values="{ type: 'other' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createEmployeeDocument,
  listEmployeeDocuments
} from '@/services/api.js'

const columns = [
  { name: 'employee_id', label: 'Funcionário', field: 'employee_id' },
  { name: 'title', label: 'Título', field: 'title' },
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'expires_at', label: 'Vence em', field: 'expires_at' }
]
const fields = [
  {
    name: 'employee_id',
    label: 'ID funcionário',
    type: 'number',
    required: true
  },
  { name: 'title', label: 'Título', required: true },
  {
    name: 'description',
    label: 'Descrição',
    type: 'textarea',
    fullWidth: true
  },
  {
    name: 'type',
    label: 'Tipo',
    type: 'select',
    options: [
      'contract',
      'identity',
      'certificate',
      'medical',
      'benefit',
      'other'
    ].map(value => ({ label: value, value }))
  },
  { name: 'expires_at', label: 'Vence em', type: 'date', omitWhenEmpty: true }
]
</script>
