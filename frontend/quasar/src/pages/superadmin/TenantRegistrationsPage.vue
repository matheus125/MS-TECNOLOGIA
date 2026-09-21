<template>
  <ListPage
    area="Super Admin"
    title="Cadastros de Empresas"
    description="Solicitações públicas de empresas interessadas."
    :loader="listTenantRegistrations"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listTenantRegistrations } from '@/services/api.js'

const columns = [
  { name: 'company_name', label: 'Empresa', field: 'company_name' },
  { name: 'responsible_name', label: 'Responsável', field: 'responsible_name' },
  { name: 'responsible_email', label: 'Email', field: 'responsible_email' },
  { name: 'selected_plan_id', label: 'Plano', field: 'selected_plan_id' },
  { name: 'status', label: 'Status', field: 'status' },
  { name: 'created_at', label: 'Criado em', field: 'created_at' }
]
</script>
