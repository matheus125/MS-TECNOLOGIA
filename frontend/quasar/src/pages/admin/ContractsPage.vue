<template>
  <ListPage
    area="Área Administrativa"
    title="Contratos"
    :loader="listContracts"
    :columns="columns"
    :fields="fields"
    :lookup-loaders="{ clients: listClients }"
    :create-action="createContract"
    :update-action="updateContract"
    :remove-action="deleteContract"
    :default-values="{ status: 'draft' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createContract,
  deleteContract,
  listContracts,
  listClients,
  updateContract
} from '@/services/api.js'

const columns = [
  { name: 'contract_number', label: 'Número', field: 'contract_number' },
  { name: 'title', label: 'Título', field: 'title' },
  { name: 'client', label: 'Cliente', field: 'client.name' },
  { name: 'end_date', label: 'Vencimento', field: 'end_date' },
  { name: 'renewal_type', label: 'Renovação', field: 'renewal_type' },
  { name: 'status', label: 'Status', field: 'status' }
]

const fields = [
  {
    name: 'client_id',
    label: 'Cliente',
    type: 'lookup',
    lookup: 'clients',
    required: true
  },
  { name: 'service_project_id', label: 'ID projeto/serviço', type: 'number' },
  { name: 'title', label: 'Título', required: true },
  { name: 'contract_number', label: 'Número do contrato', required: true },
  { name: 'start_date', label: 'Início', type: 'date' },
  { name: 'end_date', label: 'Fim', type: 'date' },
  { name: 'value', label: 'Valor', type: 'money', prefix: 'R$ ' },
  {
    name: 'renewal_type',
    label: 'Tipo de renovação',
    type: 'select',
    options: [
      { label: 'Manual', value: 'manual' },
      { label: 'Automática', value: 'automatic' },
      { label: 'Sem renovação', value: 'none' }
    ]
  },
  {
    name: 'auto_renew',
    label: 'Renovação automática',
    type: 'select',
    options: [
      { label: 'Sim', value: true },
      { label: 'Não', value: false }
    ]
  },
  {
    name: 'notice_days_before_expiration',
    label: 'Avisar antes do vencimento',
    type: 'number'
  },
  {
    name: 'cancellation_reason',
    label: 'Motivo do cancelamento',
    type: 'textarea',
    fullWidth: true,
    omitWhenEmpty: true
  },
  { name: 'file_path', label: 'Caminho do arquivo', fullWidth: true },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Rascunho', value: 'draft' },
      { label: 'Ativo', value: 'active' },
      { label: 'Expirado', value: 'expired' },
      { label: 'Cancelado', value: 'cancelled' }
    ]
  }
]
</script>
