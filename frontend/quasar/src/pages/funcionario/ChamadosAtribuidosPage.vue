<template>
  <ListPage
    area="Área de Funcionários"
    title="Chamados atribuídos"
    :loader="listSupportTickets"
    :columns="columns"
    :fields="fields"
    :update-action="updateSupportTicket"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listSupportTickets, updateSupportTicket } from '@/services/api.js'

const columns = [
  { name: 'title', label: 'Título', field: 'title', align: 'left' },
  { name: 'priority', label: 'Prioridade', field: 'priority', align: 'left' },
  { name: 'category', label: 'Categoria', field: 'category', align: 'left' },
  { name: 'status', label: 'Status', field: 'status', align: 'left' }
]

const fields = [
  { name: 'title', label: 'Título', required: true, fullWidth: true },
  {
    name: 'description',
    label: 'Descrição',
    type: 'textarea',
    required: true,
    fullWidth: true
  },
  { name: 'category', label: 'Categoria' },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Em andamento', value: 'in_progress' },
      { label: 'Aguardando cliente', value: 'waiting_client' },
      { label: 'Resolvido', value: 'resolved' },
      { label: 'Fechado', value: 'closed' }
    ]
  }
]
</script>
