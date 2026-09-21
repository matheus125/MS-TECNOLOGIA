<template>
  <ListPage
    area="Área do Cliente"
    title="Meus Aceites"
    :loader="listDigitalAcceptances"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listDigitalAcceptances } from '@/services/api.js'

const columns = [
  { name: 'related_type', label: 'Tipo', field: 'related_type' },
  { name: 'related_id', label: 'Referência', field: 'related_id' },
  { name: 'accepted_name', label: 'Nome', field: 'accepted_name' },
  { name: 'accepted_email', label: 'E-mail', field: 'accepted_email' },
  { name: 'accepted_at', label: 'Aceito em', field: 'accepted_at' }
]
</script>
