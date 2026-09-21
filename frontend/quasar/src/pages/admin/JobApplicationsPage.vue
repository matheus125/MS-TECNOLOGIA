<template>
  <ListPage
    area="Área Administrativa"
    title="Candidaturas"
    :loader="listJobApplications"
    :columns="columns"
    :fields="fields"
    :update-action="updateJobApplication"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listJobApplications, updateJobApplication } from '@/services/api.js'

const columns = [
  { name: 'name', label: 'Nome', field: 'name' },
  { name: 'email', label: 'E-mail', field: 'email' },
  { name: 'phone', label: 'Telefone', field: 'phone' },
  { name: 'position', label: 'Vaga', field: 'position' },
  { name: 'status', label: 'Status', field: 'status' }
]

const fields = [
  { name: 'name', label: 'Nome', required: true },
  { name: 'email', label: 'E-mail', type: 'email', required: true },
  { name: 'phone', label: 'Telefone' },
  { name: 'position', label: 'Vaga' },
  { name: 'message', label: 'Mensagem', type: 'textarea', fullWidth: true },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Nova', value: 'new' },
      { label: 'Em análise', value: 'reviewing' },
      { label: 'Aprovada', value: 'approved' },
      { label: 'Rejeitada', value: 'rejected' },
      { label: 'Arquivada', value: 'archived' }
    ]
  }
]
</script>
