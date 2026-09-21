<template>
  <ListPage
    area="Minha Privacidade"
    title="Solicitações LGPD"
    description="Solicite acesso, correção, exportação, exclusão ou revogação de consentimento."
    :loader="listPrivacyRequests"
    :columns="columns"
    :fields="fields"
    :create-action="createPrivacyRequest"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { createPrivacyRequest, listPrivacyRequests } from '@/services/api.js'

const columns = [
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'status', label: 'Status', field: 'status' },
  { name: 'requested_at', label: 'Solicitada em', field: 'requested_at' },
  { name: 'description', label: 'Descrição', field: 'description' }
]

const fields = [
  {
    name: 'type',
    label: 'Tipo',
    type: 'select',
    required: true,
    options: [
      'data_access',
      'data_correction',
      'data_export',
      'data_deletion',
      'consent_revocation'
    ].map(value => ({ label: value, value }))
  },
  { name: 'description', label: 'Descrição', type: 'textarea', fullWidth: true }
]
</script>
