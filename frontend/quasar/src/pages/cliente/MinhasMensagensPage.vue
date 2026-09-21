<template>
  <ListPage
    area="Área do Cliente"
    title="Minhas mensagens"
    :loader="listClientMessages"
    :columns="columns"
    :fields="fields"
    :create-action="createClientMessage"
    :default-values="{ direction: 'inbound' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { createClientMessage, listClientMessages } from '@/services/api.js'

const columns = [
  { name: 'subject', label: 'Assunto', field: 'subject' },
  { name: 'direction', label: 'Direção', field: 'direction' },
  { name: 'status', label: 'Status', field: 'status' },
  { name: 'created_at', label: 'Criado em', field: 'created_at' }
]
const fields = [
  { name: 'client_id', label: 'ID cliente', type: 'number', required: true },
  { name: 'subject', label: 'Assunto', required: true },
  {
    name: 'message',
    label: 'Mensagem',
    type: 'textarea',
    fullWidth: true,
    required: true
  }
]
</script>
