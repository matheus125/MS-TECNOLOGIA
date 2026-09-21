<template>
  <ListPage
    area="Área Administrativa"
    title="Comunicados"
    :loader="listAnnouncements"
    :columns="columns"
    :fields="fields"
    :create-action="createAnnouncement"
    :update-action="updateAnnouncement"
    :remove-action="deleteAnnouncement"
    :default-values="{ status: 'active' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createAnnouncement,
  deleteAnnouncement,
  listAnnouncements,
  updateAnnouncement
} from '@/services/api.js'
import { announcementRoleOptions } from '@/services/roles.js'

const columns = [
  { name: 'title', label: 'Título', field: 'title' },
  { name: 'target_role', label: 'Perfil', field: 'target_role' },
  { name: 'starts_at', label: 'Início', field: 'starts_at' },
  { name: 'status', label: 'Status', field: 'status' }
]

const fields = [
  { name: 'title', label: 'Título', required: true, fullWidth: true },
  {
    name: 'message',
    label: 'Mensagem',
    type: 'textarea',
    required: true,
    fullWidth: true
  },
  {
    name: 'target_role',
    label: 'Perfil alvo',
    type: 'select',
    options: announcementRoleOptions
  },
  { name: 'starts_at', label: 'Início', type: 'date' },
  { name: 'ends_at', label: 'Fim', type: 'date' },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Ativo', value: 'active' },
      { label: 'Inativo', value: 'inactive' },
      { label: 'Expirado', value: 'expired' }
    ]
  }
]
</script>
