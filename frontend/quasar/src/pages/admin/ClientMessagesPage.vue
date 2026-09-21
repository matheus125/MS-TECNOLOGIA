<template>
  <ListPage
    area="Área Administrativa"
    title="Mensagens de clientes"
    :loader="listClientMessages"
    :columns="columns"
    :fields="fields"
    :create-action="createClientMessage"
    :update-action="updateClientMessage"
    :default-values="{ direction: 'outbound', status: 'unread' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createClientMessage,
  listClientMessages,
  updateClientMessage
} from '@/services/api.js'

const columns = [
  { name: 'client', label: 'Cliente', field: 'client.name' },
  { name: 'subject', label: 'Assunto', field: 'subject' },
  { name: 'direction', label: 'Direção', field: 'direction' },
  { name: 'status', label: 'Status', field: 'status' }
]

const fields = [
  { name: 'client_id', label: 'ID do cliente', type: 'number', required: true },
  { name: 'subject', label: 'Assunto', required: true },
  {
    name: 'message',
    label: 'Mensagem',
    type: 'textarea',
    fullWidth: true,
    required: true
  },
  {
    name: 'direction',
    label: 'Direção',
    type: 'select',
    options: [
      { label: 'Entrada', value: 'inbound' },
      { label: 'Saída', value: 'outbound' }
    ]
  }
]
</script>
