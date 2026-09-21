<template>
  <ListPage
    area="Área Administrativa"
    title="Avaliações"
    :loader="listServiceRatings"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listServiceRatings } from '@/services/api.js'

const columns = [
  { name: 'client_id', label: 'Cliente', field: 'client_id' },
  { name: 'ticket_id', label: 'Chamado', field: 'ticket_id' },
  { name: 'service_order_id', label: 'OS', field: 'service_order_id' },
  { name: 'rating', label: 'Nota', field: 'rating' },
  { name: 'comment', label: 'Comentário', field: 'comment' }
]
</script>
