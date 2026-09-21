<template>
  <ListPage
    area="Área Administrativa"
    title="Ordens de Serviço"
    :loader="listServiceOrders"
    :columns="columns"
    :fields="fields"
    :create-action="createServiceOrder"
    :update-action="updateServiceOrder"
    :default-values="{ status: 'open' }"
    :lookup-loaders="{
      clients: listClients,
      employees: listEmployees,
      tickets: listSupportTickets,
      equipments: listClientEquipments
    }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createServiceOrder,
  listClientEquipments,
  listClients,
  listEmployees,
  listSupportTickets,
  listServiceOrders,
  updateServiceOrder
} from '@/services/api.js'

const columns = [
  { name: 'number', label: 'Número', field: 'number' },
  { name: 'title', label: 'Título', field: 'title' },
  { name: 'client', label: 'Cliente', field: 'client.name' },
  { name: 'employee', label: 'Responsável', field: 'employee.name' },
  { name: 'equipment', label: 'Equipamento', field: 'equipment.name' },
  { name: 'status', label: 'Status', field: 'status' }
]

const fields = [
  { name: 'client_id', label: 'Cliente', type: 'lookup', lookup: 'clients' },
  {
    name: 'ticket_id',
    label: 'Chamado',
    type: 'lookup',
    lookup: 'tickets',
    omitWhenEmpty: true
  },
  {
    name: 'employee_id',
    label: 'Funcionário',
    type: 'lookup',
    lookup: 'employees',
    omitWhenEmpty: true
  },
  {
    name: 'equipment_id',
    label: 'Equipamento',
    type: 'lookup',
    lookup: 'equipments',
    omitWhenEmpty: true
  },
  { name: 'title', label: 'Título', required: true, fullWidth: true },
  {
    name: 'description',
    label: 'Descrição',
    type: 'textarea',
    fullWidth: true
  },
  { name: 'service_type', label: 'Tipo de serviço' },
  {
    name: 'scheduled_at',
    label: 'Agendada para',
    type: 'datetime',
    omitWhenEmpty: true
  },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Aberta', value: 'open' },
      { label: 'Agendada', value: 'scheduled' },
      { label: 'Em andamento', value: 'in_progress' },
      { label: 'Concluída', value: 'completed' },
      { label: 'Cancelada', value: 'cancelled' }
    ]
  }
]
</script>
