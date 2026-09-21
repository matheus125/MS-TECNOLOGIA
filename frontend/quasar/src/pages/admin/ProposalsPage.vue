<template>
  <ListPage
    area="Gestão Comercial"
    title="Propostas"
    description="Propostas comerciais enviadas para clientes."
    :loader="listProposals"
    :columns="columns"
    :fields="fields"
    :lookup-loaders="{ clients: listClients }"
    :create-action="createProposal"
    :update-action="updateProposal"
    :default-values="{ status: 'draft' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createProposal,
  listClients,
  listProposals,
  updateProposal
} from '@/services/api.js'

const columns = [
  {
    name: 'proposal_number',
    label: 'Número',
    field: 'proposal_number',
    align: 'left'
  },
  { name: 'title', label: 'Título', field: 'title', align: 'left' },
  { name: 'client', label: 'Cliente', field: 'client.name', align: 'left' },
  { name: 'value', label: 'Valor', field: 'value', align: 'left' },
  {
    name: 'valid_until',
    label: 'Validade',
    field: 'valid_until',
    align: 'left'
  },
  { name: 'status', label: 'Status', field: 'status', align: 'left' }
]

const fields = [
  { name: 'client_id', label: 'Cliente', type: 'lookup', lookup: 'clients' },
  { name: 'title', label: 'Título', fullWidth: true },
  {
    name: 'description',
    label: 'Descrição',
    type: 'textarea',
    fullWidth: true
  },
  { name: 'value', label: 'Valor', type: 'number' },
  { name: 'valid_until', label: 'Validade', type: 'date' },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Rascunho', value: 'draft' },
      { label: 'Enviada', value: 'sent' },
      { label: 'Aprovada', value: 'approved' },
      { label: 'Rejeitada', value: 'rejected' },
      { label: 'Expirada', value: 'expired' },
      { label: 'Cancelada', value: 'cancelled' }
    ]
  }
]
</script>
