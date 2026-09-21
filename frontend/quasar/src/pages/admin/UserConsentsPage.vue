<template>
  <ListPage
    area="LGPD"
    title="Consentimentos"
    description="Histórico de aceites e revogações de consentimento."
    :loader="listUserConsents"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listUserConsents } from '@/services/api.js'

const columns = [
  { name: 'id', label: '#', field: 'id' },
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'version', label: 'Versão', field: 'version' },
  { name: 'accepted_at', label: 'Aceito em', field: 'accepted_at' },
  { name: 'revoked_at', label: 'Revogado em', field: 'revoked_at' },
  { name: 'ip_address', label: 'IP', field: 'ip_address' }
]
</script>
