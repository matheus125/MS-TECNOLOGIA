<template>
  <ListPage
    area="Super Admin"
    title="Assinaturas"
    description="Assinaturas das empresas."
    :loader="listSubscriptions"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listSubscriptions } from '@/services/api.js'

const columns = [
  { name: 'tenant_id', label: 'Empresa', field: 'tenant_id' },
  { name: 'plan', label: 'Plano', field: 'plan.name' },
  { name: 'status', label: 'Status', field: 'status' },
  { name: 'started_at', label: 'Início', field: 'started_at' },
  { name: 'trial_ends_at', label: 'Fim trial', field: 'trial_ends_at' },
  { name: 'ends_at', label: 'Fim', field: 'ends_at' }
]
</script>
