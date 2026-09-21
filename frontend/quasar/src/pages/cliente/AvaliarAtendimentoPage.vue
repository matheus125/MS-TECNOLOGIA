<template>
  <ListPage
    area="Área do Cliente"
    title="Avaliar atendimento"
    :loader="listServiceRatings"
    :columns="columns"
    :fields="fields"
    :create-action="createServiceRating"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { createServiceRating, listServiceRatings } from '@/services/api.js'

const columns = [
  { name: 'ticket_id', label: 'Chamado', field: 'ticket_id' },
  { name: 'service_order_id', label: 'OS', field: 'service_order_id' },
  { name: 'rating', label: 'Nota', field: 'rating' },
  { name: 'comment', label: 'Comentário', field: 'comment' }
]
const fields = [
  { name: 'client_id', label: 'ID cliente', type: 'number', required: true },
  {
    name: 'ticket_id',
    label: 'ID chamado',
    type: 'number',
    omitWhenEmpty: true
  },
  {
    name: 'service_order_id',
    label: 'ID OS',
    type: 'number',
    omitWhenEmpty: true
  },
  { name: 'rating', label: 'Nota', type: 'number', required: true },
  { name: 'comment', label: 'Comentário', type: 'textarea', fullWidth: true }
]
</script>
