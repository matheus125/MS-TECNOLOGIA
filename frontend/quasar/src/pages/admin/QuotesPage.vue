<template>
  <ListPage
    area="Área Administrativa"
    title="Orçamentos"
    :loader="listQuotes"
    :columns="columns"
    :fields="fields"
    :lookup-loaders="{ clients: listClients, leads: listLeads }"
    :create-action="createQuote"
    :update-action="updateQuote"
    :default-values="{ status: 'draft', discount: 0 }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createQuote,
  listClients,
  listLeads,
  listQuotes,
  updateQuote
} from '@/services/api.js'

const columns = [
  { name: 'quote_number', label: 'Número', field: 'quote_number' },
  { name: 'title', label: 'Título', field: 'title' },
  { name: 'client', label: 'Cliente', field: 'client.name' },
  { name: 'lead', label: 'Lead', field: 'lead.name' },
  { name: 'total', label: 'Total', field: 'total' },
  { name: 'status', label: 'Status', field: 'status' }
]

const fields = [
  {
    name: 'client_id',
    label: 'Cliente',
    type: 'lookup',
    lookup: 'clients',
    omitWhenEmpty: true
  },
  {
    name: 'lead_id',
    label: 'Lead',
    type: 'lookup',
    lookup: 'leads',
    omitWhenEmpty: true
  },
  { name: 'quote_number', label: 'Número', omitWhenEmpty: true },
  { name: 'title', label: 'Título', required: true, fullWidth: true },
  {
    name: 'description',
    label: 'Descrição',
    type: 'textarea',
    fullWidth: true
  },
  { name: 'discount', label: 'Desconto', type: 'number' },
  { name: 'valid_until', label: 'Validade', type: 'date' },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Rascunho', value: 'draft' },
      { label: 'Enviado', value: 'sent' },
      { label: 'Aprovado', value: 'approved' },
      { label: 'Rejeitado', value: 'rejected' },
      { label: 'Expirado', value: 'expired' },
      { label: 'Cancelado', value: 'cancelled' }
    ]
  }
]
</script>
