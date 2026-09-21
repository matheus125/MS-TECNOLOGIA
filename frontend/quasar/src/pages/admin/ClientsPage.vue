<template>
  <ListPage
    area="Área Administrativa"
    title="Clientes"
    :loader="listClients"
    :columns="columns"
    :fields="fields"
    :create-action="createClient"
    :update-action="updateClient"
    :remove-action="deleteClient"
    :default-values="{ status: 'active' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createClient,
  deleteClient,
  listClients,
  updateClient
} from '@/services/api.js'

const columns = [
  { name: 'id', label: 'ID', field: 'id', align: 'left' },
  { name: 'name', label: 'Nome', field: 'name', align: 'left' },
  { name: 'email', label: 'Email', field: 'email', align: 'left' },
  {
    name: 'company_name',
    label: 'Empresa',
    field: 'company_name',
    align: 'left'
  },
  { name: 'status', label: 'Status', field: 'status', align: 'left' }
]

const statusOptions = [
  { label: 'Ativo', value: 'active' },
  { label: 'Inativo', value: 'inactive' },
  { label: 'Bloqueado', value: 'blocked' }
]

const fields = [
  { name: 'user_id', label: 'ID do usuário vinculado', type: 'number' },
  { name: 'name', label: 'Nome', required: true },
  { name: 'document', label: 'CPF/CNPJ', mask: '###.###.###-##' },
  { name: 'phone', label: 'Telefone', mask: '(##) #####-####' },
  { name: 'email', label: 'Email', type: 'email' },
  { name: 'company_name', label: 'Empresa' },
  { name: 'company_document', label: 'CNPJ', mask: '##.###.###/####-##' },
  { name: 'address', label: 'Endereço', fullWidth: true },
  { name: 'city', label: 'Cidade' },
  { name: 'state', label: 'UF', mask: 'AA' },
  { name: 'zip_code', label: 'CEP', mask: '#####-###' },
  { name: 'status', label: 'Status', type: 'select', options: statusOptions }
]
</script>
