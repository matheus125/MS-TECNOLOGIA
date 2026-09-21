<template>
  <ListPage
    area="Área Administrativa"
    title="Automações"
    :loader="listAutomationRules"
    :columns="columns"
    :fields="fields"
    :create-action="createAutomationRule"
    :update-action="updateAutomationRule"
    :remove-action="deleteAutomationRule"
    :default-values="{ status: 'active', actions: [] }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createAutomationRule,
  deleteAutomationRule,
  listAutomationRules,
  updateAutomationRule
} from '@/services/api.js'

const columns = [
  { name: 'name', label: 'Nome', field: 'name' },
  { name: 'trigger', label: 'Gatilho', field: 'trigger' },
  { name: 'status', label: 'Status', field: 'status' }
]

const fields = [
  { name: 'name', label: 'Nome', required: true },
  { name: 'trigger', label: 'Gatilho', required: true },
  {
    name: 'actions',
    label: 'Ações JSON',
    type: 'textarea',
    fullWidth: true,
    required: true
  },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Ativa', value: 'active' },
      { label: 'Inativa', value: 'inactive' }
    ]
  }
]
</script>
