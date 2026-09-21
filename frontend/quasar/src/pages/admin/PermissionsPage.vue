<template>
  <ListPage
    area="Segurança"
    title="Permissões"
    description="Permissões granulares disponíveis para perfis e usuários."
    :loader="loadPermissions"
    :columns="columns"
    :fields="fields"
    :create-action="createPermission"
    :update-action="updatePermission"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createPermission,
  listPermissions,
  updatePermission
} from '@/services/api.js'

async function loadPermissions() {
  const response = await listPermissions()
  return { data: response.data?.permissions }
}

const columns = [
  { name: 'id', label: '#', field: 'id' },
  { name: 'name', label: 'Permissão', field: 'name' },
  { name: 'module', label: 'Módulo', field: 'module' },
  { name: 'description', label: 'Descrição', field: 'description' }
]

const fields = [
  { name: 'name', label: 'Permissão', required: true },
  { name: 'module', label: 'Módulo', required: true },
  { name: 'description', label: 'Descrição', fullWidth: true }
]
</script>
