<template>
  <ListPage
    area="Área Administrativa"
    title="Equipamentos dos Clientes"
    :loader="listClientEquipments"
    :columns="columns"
    :fields="fields"
    :create-action="createClientEquipment"
    :update-action="updateClientEquipment"
    :remove-action="deleteClientEquipment"
    :default-values="{ status: 'active' }"
    :lookup-loaders="{ clients: listClients }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createClientEquipment,
  deleteClientEquipment,
  listClientEquipments,
  listClients,
  updateClientEquipment
} from '@/services/api.js'

const columns = [
  { name: 'name', label: 'Equipamento', field: 'name' },
  { name: 'client', label: 'Cliente', field: 'client.name' },
  { name: 'brand', label: 'Marca', field: 'brand' },
  { name: 'model', label: 'Modelo', field: 'model' },
  { name: 'serial_number', label: 'Série', field: 'serial_number' },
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
  { name: 'name', label: 'Nome', required: true },
  { name: 'brand', label: 'Marca' },
  { name: 'model', label: 'Modelo' },
  { name: 'serial_number', label: 'Número de série' },
  { name: 'patrimony_number', label: 'Patrimônio' },
  {
    name: 'description',
    label: 'Descrição',
    type: 'textarea',
    fullWidth: true
  },
  { name: 'installation_date', label: 'Instalação', type: 'date' },
  { name: 'warranty_until', label: 'Garantia até', type: 'date' },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Ativo', value: 'active' },
      { label: 'Inativo', value: 'inactive' },
      { label: 'Manutenção', value: 'maintenance' },
      { label: 'Substituído', value: 'replaced' },
      { label: 'Descartado', value: 'discarded' }
    ]
  }
]
</script>
