<template>
  <ListPage
    area="Área Administrativa"
    title="Mensagens WhatsApp"
    :loader="listWhatsappMessages"
    :columns="columns"
    :fields="fields"
    :create-action="sendWhatsappMessage"
    :default-values="{ type: 'custom' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listWhatsappMessages, sendWhatsappMessage } from '@/services/api.js'

const columns = [
  { name: 'phone', label: 'Telefone', field: 'phone' },
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'status', label: 'Status', field: 'status' },
  { name: 'sent_at', label: 'Enviado em', field: 'sent_at' }
]

const fields = [
  {
    name: 'client_id',
    label: 'ID do cliente',
    type: 'number',
    omitWhenEmpty: true
  },
  { name: 'phone', label: 'Telefone', required: true },
  {
    name: 'type',
    label: 'Tipo',
    type: 'select',
    options: [
      'invoice',
      'ticket',
      'contract',
      'reminder',
      'support',
      'custom'
    ].map(value => ({ label: value, value }))
  },
  {
    name: 'message',
    label: 'Mensagem',
    type: 'textarea',
    fullWidth: true,
    required: true
  }
]
</script>
