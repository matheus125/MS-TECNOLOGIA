<template>
  <ListPage
    area="Área Administrativa"
    title="Funcionários"
    :loader="listEmployees"
    :columns="columns"
    :fields="fields"
    :create-action="createEmployee"
    :update-action="updateEmployee"
    :remove-action="deleteEmployee"
    :default-values="{ status: 'active' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createEmployee,
  deleteEmployee,
  listEmployees,
  updateEmployee
} from '@/services/api.js'

const columns = [
  { name: 'id', label: 'ID', field: 'id', align: 'left' },
  { name: 'name', label: 'Nome', field: 'name', align: 'left' },
  { name: 'email', label: 'Email', field: 'email', align: 'left' },
  { name: 'position', label: 'Cargo', field: 'position', align: 'left' },
  {
    name: 'department',
    label: 'Departamento',
    field: 'department',
    align: 'left'
  },
  { name: 'status', label: 'Status', field: 'status', align: 'left' }
]

const fields = [
  { name: 'user_id', label: 'ID do usuário vinculado', type: 'number' },
  { name: 'name', label: 'Nome', required: true },
  { name: 'document', label: 'CPF', mask: '###.###.###-##' },
  { name: 'phone', label: 'Telefone', mask: '(##) #####-####' },
  { name: 'email', label: 'Email', type: 'email' },
  { name: 'position', label: 'Cargo' },
  { name: 'department', label: 'Departamento' },
  { name: 'admission_date', label: 'Admissão', type: 'date' },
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
