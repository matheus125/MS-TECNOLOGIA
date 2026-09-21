<template>
  <ListPage
    area="Área Administrativa"
    title="Solicitações Públicas de Suporte"
    :loader="listPublicSupportRequests"
    :columns="columns"
    :fields="fields"
    :update-action="updatePublicSupportRequest"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  listPublicSupportRequests,
  updatePublicSupportRequest
} from '@/services/api.js'

const columns = [
  { name: 'name', label: 'Nome', field: 'name' },
  { name: 'email', label: 'E-mail', field: 'email' },
  { name: 'company_name', label: 'Empresa', field: 'company_name' },
  { name: 'subject', label: 'Assunto', field: 'subject' },
  { name: 'status', label: 'Status', field: 'status' }
]

const fields = [
  { name: 'name', label: 'Nome', required: true },
  { name: 'email', label: 'E-mail', type: 'email', required: true },
  { name: 'phone', label: 'Telefone' },
  { name: 'company_name', label: 'Empresa' },
  { name: 'subject', label: 'Assunto', required: true },
  { name: 'message', label: 'Mensagem', type: 'textarea', fullWidth: true },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Nova', value: 'new' },
      { label: 'Revisada', value: 'reviewed' },
      { label: 'Convertida', value: 'converted' },
      { label: 'Descartada', value: 'discarded' }
    ]
  }
]
</script>
