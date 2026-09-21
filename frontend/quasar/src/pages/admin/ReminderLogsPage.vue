<template>
  <ListPage
    area="Área Administrativa"
    title="Lembretes"
    :loader="listReminderLogs"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listReminderLogs } from '@/services/api.js'

const columns = [
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'recipient_email', label: 'Destinatário', field: 'recipient_email' },
  { name: 'status', label: 'Status', field: 'status' },
  { name: 'created_at', label: 'Criado em', field: 'created_at' }
]
</script>
