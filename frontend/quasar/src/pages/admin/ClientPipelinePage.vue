<template>
  <ListPage
    area="Gestão Comercial"
    title="Pipeline de clientes"
    description="Oportunidades comerciais por etapa."
    :loader="listClientPipeline"
    :columns="columns"
    :fields="fields"
    :create-action="createClientPipeline"
    :update-action="updateClientPipeline"
    :default-values="{ stage: 'lead', status: 'open' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createClientPipeline,
  listClientPipeline,
  updateClientPipeline
} from '@/services/api.js'

const columns = [
  { name: 'client', label: 'Cliente', field: 'client.name', align: 'left' },
  { name: 'stage', label: 'Etapa', field: 'stage', align: 'left' },
  { name: 'source', label: 'Origem', field: 'source', align: 'left' },
  {
    name: 'estimated_value',
    label: 'Valor estimado',
    field: 'estimated_value',
    align: 'left'
  },
  {
    name: 'expected_close_date',
    label: 'Fechamento',
    field: 'expected_close_date',
    align: 'left'
  },
  { name: 'status', label: 'Status', field: 'status', align: 'left' }
]

const fields = [
  { name: 'client_id', label: 'ID do cliente', type: 'number' },
  {
    name: 'stage',
    label: 'Etapa',
    type: 'select',
    options: [
      'lead',
      'contacted',
      'proposal_sent',
      'negotiation',
      'won',
      'lost'
    ].map(value => ({ label: value, value }))
  },
  { name: 'source', label: 'Origem' },
  { name: 'estimated_value', label: 'Valor estimado', type: 'number' },
  {
    name: 'expected_close_date',
    label: 'Previsão de fechamento',
    type: 'date'
  },
  { name: 'responsible_user_id', label: 'ID responsável', type: 'number' },
  { name: 'notes', label: 'Notas', type: 'textarea', fullWidth: true }
]
</script>
