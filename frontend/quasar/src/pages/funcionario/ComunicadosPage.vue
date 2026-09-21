<template>
  <ListPage
    area="Área de Funcionários"
    title="Comunicados"
    :loader="listAnnouncements"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listAnnouncements } from '@/services/api.js'

const columns = [
  { name: 'title', label: 'Título', field: 'title' },
  { name: 'message', label: 'Mensagem', field: 'message' },
  { name: 'starts_at', label: 'Início', field: 'starts_at' },
  { name: 'status', label: 'Status', field: 'status' }
]
</script>
