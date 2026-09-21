<template>
  <ListPage
    area="Área Administrativa"
    title="Agenda"
    :loader="listAppointments"
    :columns="columns"
    :fields="fields"
    :create-action="createAppointment"
    :update-action="updateAppointment"
    :remove-action="deleteAppointment"
    :default-values="{ type: 'technical_visit', status: 'scheduled' }"
    :lookup-loaders="{ clients: listClients, employees: listEmployees }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createAppointment,
  deleteAppointment,
  listAppointments,
  listClients,
  listEmployees,
  updateAppointment
} from '@/services/api.js'

const columns = [
  { name: 'title', label: 'Título', field: 'title' },
  { name: 'client', label: 'Cliente', field: 'client.name' },
  { name: 'employee', label: 'Funcionário', field: 'employee.name' },
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'scheduled_at', label: 'Data', field: 'scheduled_at' },
  { name: 'status', label: 'Status', field: 'status' }
]

const fields = [
  { name: 'client_id', label: 'Cliente', type: 'lookup', lookup: 'clients' },
  {
    name: 'employee_id',
    label: 'Funcionário',
    type: 'lookup',
    lookup: 'employees'
  },
  { name: 'title', label: 'Título', required: true, fullWidth: true },
  {
    name: 'description',
    label: 'Descrição',
    type: 'textarea',
    fullWidth: true
  },
  {
    name: 'type',
    label: 'Tipo',
    type: 'select',
    options: [
      { label: 'Reunião', value: 'meeting' },
      { label: 'Visita técnica', value: 'technical_visit' },
      { label: 'Suporte remoto', value: 'remote_support' },
      { label: 'Entrega', value: 'delivery' },
      { label: 'Instalação', value: 'installation' },
      { label: 'Manutenção', value: 'maintenance' }
    ]
  },
  {
    name: 'scheduled_at',
    label: 'Agendado para',
    type: 'datetime',
    required: true
  },
  { name: 'location', label: 'Local', fullWidth: true },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Agendado', value: 'scheduled' },
      { label: 'Em andamento', value: 'in_progress' },
      { label: 'Concluído', value: 'completed' },
      { label: 'Cancelado', value: 'cancelled' },
      { label: 'Não compareceu', value: 'missed' }
    ]
  }
]
</script>
