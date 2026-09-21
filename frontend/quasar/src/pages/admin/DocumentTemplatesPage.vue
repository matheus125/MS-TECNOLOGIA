<template>
  <ListPage
    area="Área Administrativa"
    title="Modelos de documentos"
    :loader="listDocumentTemplates"
    :columns="columns"
    :fields="fields"
    :create-action="createDocumentTemplate"
    :update-action="updateDocumentTemplate"
    :remove-action="deleteDocumentTemplate"
    :default-values="{ status: 'active', type: 'contract' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createDocumentTemplate,
  deleteDocumentTemplate,
  listDocumentTemplates,
  updateDocumentTemplate
} from '@/services/api.js'

const columns = [
  { name: 'name', label: 'Nome', field: 'name' },
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'status', label: 'Status', field: 'status' },
  { name: 'created_at', label: 'Criado em', field: 'created_at' }
]

const fields = [
  { name: 'name', label: 'Nome', required: true },
  {
    name: 'type',
    label: 'Tipo',
    type: 'select',
    options: [
      'contract',
      'proposal',
      'quote',
      'invoice',
      'service_order',
      'email'
    ].map(value => ({ label: value, value }))
  },
  { name: 'description', label: 'Descrição', fullWidth: true },
  {
    name: 'content',
    label: 'Conteúdo',
    type: 'textarea',
    fullWidth: true,
    required: true
  },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Ativo', value: 'active' },
      { label: 'Inativo', value: 'inactive' }
    ]
  }
]
</script>
