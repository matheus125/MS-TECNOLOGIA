<template>
  <ListPage
    area="Área de Suporte"
    title="Chamados"
    :loader="listSupportTickets"
    :columns="columns"
    :fields="fields"
    :create-action="createSupportTicket"
    :update-action="updateSupportTicket"
    :default-values="{ priority: 'medium', status: 'open' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createSupportTicket,
  listSupportTickets,
  updateSupportTicket
} from '@/services/api.js'

const columns = [
  { name: 'id', label: 'ID', field: 'id', align: 'left' },
  { name: 'title', label: 'Título', field: 'title', align: 'left' },
  { name: 'priority', label: 'Prioridade', field: 'priority', align: 'left' },
  { name: 'category', label: 'Categoria', field: 'category', align: 'left' },
  { name: 'status', label: 'Status', field: 'status', align: 'left' }
]

const fields = [
  { name: 'client_id', label: 'ID do cliente', type: 'number' },
  { name: 'assigned_to', label: 'ID do responsável', type: 'number' },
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
    name: 'priority',
    label: 'Prioridade',
    type: 'select',
    options: [
      { label: 'Baixa', value: 'low' },
      { label: 'Média', value: 'medium' },
      { label: 'Alta', value: 'high' },
      { label: 'Urgente', value: 'urgent' }
    ]
  },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Aberto', value: 'open' },
      { label: 'Em andamento', value: 'in_progress' },
      { label: 'Aguardando cliente', value: 'waiting_client' },
      { label: 'Resolvido', value: 'resolved' },
      { label: 'Fechado', value: 'closed' },
      { label: 'Cancelado', value: 'cancelled' }
    ]
  }
]
</script>
