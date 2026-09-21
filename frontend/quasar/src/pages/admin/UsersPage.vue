<template>
  <ListPage
    area="Área Administrativa"
    title="Usuários"
    :loader="listUsers"
    :columns="columns"
    :fields="fields"
    :create-action="createUser"
    :update-action="updateUser"
    :remove-action="deleteUser"
    :default-values="{ role: 'cliente', status: 'active' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createUser,
  deleteUser,
  listUsers,
  updateUser
} from '@/services/api.js'
import { roleOptions } from '@/services/roles.js'

const columns = [
  { name: 'id', label: 'ID', field: 'id', align: 'left' },
  { name: 'name', label: 'Nome', field: 'name', align: 'left' },
  { name: 'email', label: 'Email', field: 'email', align: 'left' },
  { name: 'role', label: 'Perfil', field: 'role', align: 'left' },
  { name: 'status', label: 'Status', field: 'status', align: 'left' }
]

const fields = [
  { name: 'name', label: 'Nome', required: true },
  { name: 'email', label: 'Email', type: 'email', required: true },
  { name: 'password', label: 'Senha', type: 'password', omitWhenEmpty: true },
  {
    name: 'role',
    label: 'Perfil',
    type: 'select',
    required: true,
    options: roleOptions
  },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    required: true,
    options: [
      { label: 'Ativo', value: 'active' },
      { label: 'Inativo', value: 'inactive' },
      { label: 'Bloqueado', value: 'blocked' }
    ]
  }
]
</script>
