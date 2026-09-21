<template>
  <ListPage
    area="Área Administrativa"
    title="Serviços e Projetos"
    :loader="listServiceProjects"
    :columns="columns"
    :fields="fields"
    :lookup-loaders="{ clients: listClients, employees: listEmployees }"
    :create-action="createServiceProject"
    :update-action="updateServiceProject"
    :remove-action="deleteServiceProject"
    :default-values="{ status: 'active' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createServiceProject,
  deleteServiceProject,
  listServiceProjects,
  listClients,
  listEmployees,
  updateServiceProject
} from '@/services/api.js'

const columns = [
  { name: 'title', label: 'Título', field: 'title' },
  { name: 'client', label: 'Cliente', field: 'client.name' },
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'monthly_value', label: 'Mensal', field: 'monthly_value' },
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
  { name: 'title', label: 'Título', required: true, fullWidth: true },
  {
    name: 'description',
    label: 'Descrição',
    type: 'textarea',
    fullWidth: true
  },
  { name: 'type', label: 'Tipo' },
  { name: 'start_date', label: 'Início', type: 'date' },
  { name: 'end_date', label: 'Fim', type: 'date' },
  {
    name: 'monthly_value',
    label: 'Valor mensal',
    type: 'money',
    prefix: 'R$ '
  },
  {
    name: 'contract_value',
    label: 'Valor contrato',
    type: 'money',
    prefix: 'R$ '
  },
  {
    name: 'responsible_employee_id',
    label: 'Responsável',
    type: 'lookup',
    lookup: 'employees'
  },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Ativo', value: 'active' },
      { label: 'Pausado', value: 'paused' },
      { label: 'Concluído', value: 'completed' },
      { label: 'Cancelado', value: 'cancelled' }
    ]
  }
]
</script>
