<template>
  <ListPage
    area="Área do Cliente"
    title="Meus projetos"
    :loader="listServiceProjects"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listServiceProjects } from '@/services/api.js'

const columns = [
  { name: 'title', label: 'Título', field: 'title' },
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'start_date', label: 'Início', field: 'start_date' },
  { name: 'end_date', label: 'Fim', field: 'end_date' },
  { name: 'status', label: 'Status', field: 'status' }
]
</script>
