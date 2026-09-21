<template>
  <ListPage
    area="Área do Cliente"
    title="Meus documentos"
    :loader="listDocuments"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listDocuments } from '@/services/api.js'

const columns = [
  { name: 'title', label: 'Título', field: 'title' },
  { name: 'description', label: 'Descrição', field: 'description' },
  { name: 'file_type', label: 'Tipo', field: 'file_type' },
  { name: 'created_at', label: 'Criado em', field: 'created_at' }
]
</script>
