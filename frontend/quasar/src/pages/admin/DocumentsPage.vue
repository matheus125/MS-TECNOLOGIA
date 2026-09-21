<template>
  <ListPage
    area="Área Administrativa"
    title="Documentos"
    :loader="listDocuments"
    :columns="columns"
    :fields="fields"
    :create-action="createDocument"
    :remove-action="deleteDocument"
    :default-values="{ visibility: 'client' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createDocument,
  deleteDocument,
  listDocuments
} from '@/services/api.js'

const columns = [
  { name: 'title', label: 'Título', field: 'title' },
  { name: 'client', label: 'Cliente', field: 'client.name' },
  { name: 'file_type', label: 'Tipo', field: 'file_type' },
  { name: 'visibility', label: 'Visibilidade', field: 'visibility' }
]

const fields = [
  { name: 'client_id', label: 'ID do cliente', type: 'number' },
  { name: 'title', label: 'Título', required: true },
  {
    name: 'description',
    label: 'Descrição',
    type: 'textarea',
    fullWidth: true
  },
  { name: 'file_path', label: 'Caminho do arquivo', fullWidth: true },
  { name: 'file_type', label: 'Tipo do arquivo' },
  {
    name: 'visibility',
    label: 'Visibilidade',
    type: 'select',
    options: [
      { label: 'Cliente', value: 'client' },
      { label: 'Interno', value: 'internal' },
      { label: 'Público', value: 'public' }
    ]
  }
]
</script>
