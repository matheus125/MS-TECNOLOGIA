<template>
  <ListPage
    area="Área de Funcionários"
    title="Meus documentos"
    :loader="listEmployeeDocuments"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listEmployeeDocuments } from '@/services/api.js'

const columns = [
  { name: 'title', label: 'Título', field: 'title' },
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'expires_at', label: 'Vence em', field: 'expires_at' }
]
</script>
