<template>
  <ListPage
    area="Área de Suporte"
    title="Clientes"
    :loader="listClients"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listClients } from '@/services/api.js'

const columns = [
  { name: 'name', label: 'Nome', field: 'name', align: 'left' },
  { name: 'email', label: 'Email', field: 'email', align: 'left' },
  {
    name: 'company_name',
    label: 'Empresa',
    field: 'company_name',
    align: 'left'
  },
  { name: 'status', label: 'Status', field: 'status', align: 'left' }
]
</script>
