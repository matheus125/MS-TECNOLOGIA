<template>
  <ListPage
    area="SaaS"
    title="Tenants"
    description="Preparação multiempresa. Ainda sem isolamento ativo."
    :loader="listTenants"
    :columns="columns"
    :fields="fields"
    :create-action="createTenant"
    :update-action="updateTenant"
    :default-values="{ status: 'active' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { createTenant, listTenants, updateTenant } from '@/services/api.js'

const columns = [
  { name: 'name', label: 'Nome', field: 'name', align: 'left' },
  { name: 'document', label: 'Documento', field: 'document', align: 'left' },
  { name: 'domain', label: 'Domínio', field: 'domain', align: 'left' },
  { name: 'status', label: 'Status', field: 'status', align: 'left' }
]

const fields = [
  { name: 'name', label: 'Nome' },
  { name: 'document', label: 'Documento' },
  { name: 'domain', label: 'Domínio' },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Ativo', value: 'active' },
      { label: 'Inativo', value: 'inactive' },
      { label: 'Bloqueado', value: 'blocked' }
    ]
  }
]
</script>
