<template>
  <ListPage
    area="LGPD"
    title="Solicitações de Privacidade"
    description="Pedidos de acesso, correção, exportação, exclusão e revogação de dados."
    :loader="listPrivacyRequests"
    :columns="columns"
    :fields="fields"
    :update-action="updatePrivacyRequest"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listPrivacyRequests, updatePrivacyRequest } from '@/services/api.js'

const columns = [
  { name: 'id', label: '#', field: 'id' },
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'status', label: 'Status', field: 'status' },
  { name: 'user', label: 'Usuário', field: 'user.name' },
  { name: 'requested_at', label: 'Solicitada em', field: 'requested_at' },
  { name: 'description', label: 'Descrição', field: 'description' }
]

const fields = [
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: ['pending', 'in_review', 'completed', 'rejected'].map(value => ({
      label: value,
      value
    }))
  },
  { name: 'description', label: 'Descrição', type: 'textarea', fullWidth: true }
]
</script>
