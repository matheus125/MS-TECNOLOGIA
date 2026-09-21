<template>
  <ListPage
    area="Área de Funcionários"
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
  { name: 'client', label: 'Cliente', field: 'client.name' },
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'end_date', label: 'Fim', field: 'end_date' },
  { name: 'status', label: 'Status', field: 'status' }
]
</script>
