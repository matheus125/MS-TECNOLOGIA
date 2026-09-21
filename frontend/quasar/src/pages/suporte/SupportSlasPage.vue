<template>
  <ListPage
    area="Área de Suporte"
    title="SLAs"
    description="Prazos de primeira resposta e resolução por prioridade."
    :loader="listSupportSlas"
    :columns="columns"
    :fields="fields"
    :create-action="createSupportSla"
    :update-action="updateSupportSla"
    :remove-action="deleteSupportSla"
    :default-values="{ status: 'active' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createSupportSla,
  deleteSupportSla,
  listSupportSlas,
  updateSupportSla
} from '@/services/api.js'

const columns = [
  { name: 'name', label: 'Nome', field: 'name', align: 'left' },
  { name: 'priority', label: 'Prioridade', field: 'priority', align: 'left' },
  {
    name: 'response_time_minutes',
    label: 'Resposta',
    field: 'response_time_minutes',
    align: 'left'
  },
  {
    name: 'resolution_time_minutes',
    label: 'Resolução',
    field: 'resolution_time_minutes',
    align: 'left'
  },
  { name: 'status', label: 'Status', field: 'status', align: 'left' }
]

const fields = [
  { name: 'name', label: 'Nome' },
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
    name: 'response_time_minutes',
    label: 'Minutos para resposta',
    type: 'number'
  },
  {
    name: 'resolution_time_minutes',
    label: 'Minutos para resolução',
    type: 'number'
  },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Ativo', value: 'active' },
      { label: 'Inativo', value: 'inactive' }
    ]
  }
]
</script>
