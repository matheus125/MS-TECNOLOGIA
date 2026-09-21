<template>
  <ListPage
    area="Área do Cliente"
    title="Meus PDFs"
    :loader="listDocuments"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listDocuments } from '@/services/api.js'

const columns = [
  { name: 'title', label: 'Documento', field: 'title' },
  { name: 'category', label: 'Categoria', field: 'category' },
  { name: 'created_at', label: 'Criado em', field: 'created_at' }
]
</script>
