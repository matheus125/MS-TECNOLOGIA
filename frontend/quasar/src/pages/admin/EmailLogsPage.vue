<template>
  <ListPage
    area="Área Administrativa"
    title="Histórico de emails"
    :loader="listEmailLogs"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listEmailLogs } from '@/services/api.js'

const columns = [
  { name: 'recipient_email', label: 'Destinatário', field: 'recipient_email' },
  { name: 'subject', label: 'Assunto', field: 'subject' },
  { name: 'status', label: 'Status', field: 'status' },
  { name: 'sent_at', label: 'Enviado em', field: 'sent_at' }
]
</script>
