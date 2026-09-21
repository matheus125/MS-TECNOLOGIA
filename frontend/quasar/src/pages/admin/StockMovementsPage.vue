<template>
  <ListPage
    area="Área Administrativa"
    title="Movimentações de Estoque"
    :loader="listStockMovements"
    :columns="columns"
    :fields="fields"
    :create-action="createStockMovement"
    :default-values="{ type: 'in' }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { createStockMovement, listStockMovements } from '@/services/api.js'

const columns = [
  { name: 'stock_item', label: 'Item', field: 'stock_item.name' },
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'quantity', label: 'Quantidade', field: 'quantity' },
  { name: 'reason', label: 'Motivo', field: 'reason' },
  { name: 'created_at', label: 'Data', field: 'created_at' }
]

const fields = [
  {
    name: 'stock_item_id',
    label: 'ID do item',
    type: 'number',
    required: true
  },
  {
    name: 'type',
    label: 'Tipo',
    type: 'select',
    options: [
      { label: 'Entrada', value: 'in' },
      { label: 'Saída', value: 'out' },
      { label: 'Ajuste', value: 'adjustment' }
    ]
  },
  { name: 'quantity', label: 'Quantidade', type: 'number', required: true },
  { name: 'reason', label: 'Motivo', fullWidth: true }
]
</script>
