<template>
  <ListPage
    area="Área de Funcionários"
    title="Estoque Disponível"
    :loader="listStockItems"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listStockItems } from '@/services/api.js'

const columns = [
  { name: 'name', label: 'Item', field: 'name' },
  { name: 'sku', label: 'SKU', field: 'sku' },
  { name: 'category', label: 'Categoria', field: 'category' },
  { name: 'quantity', label: 'Quantidade', field: 'quantity' },
  { name: 'unit', label: 'Unidade', field: 'unit' },
  { name: 'status', label: 'Status', field: 'status' }
]
</script>
