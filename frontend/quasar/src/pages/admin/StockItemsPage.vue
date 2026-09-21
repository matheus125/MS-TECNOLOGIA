<template>
  <ListPage
    area="Área Administrativa"
    title="Estoque"
    :loader="listStockItems"
    :columns="columns"
    :fields="fields"
    :create-action="createStockItem"
    :update-action="updateStockItem"
    :remove-action="deleteStockItem"
    :default-values="{ status: 'active', unit: 'un', quantity: 0 }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import {
  createStockItem,
  deleteStockItem,
  listStockItems,
  updateStockItem
} from '@/services/api.js'

const columns = [
  { name: 'name', label: 'Item', field: 'name' },
  { name: 'sku', label: 'SKU', field: 'sku' },
  { name: 'category', label: 'Categoria', field: 'category' },
  { name: 'quantity', label: 'Quantidade', field: 'quantity' },
  { name: 'minimum_quantity', label: 'Mínimo', field: 'minimum_quantity' },
  { name: 'status', label: 'Status', field: 'status' }
]

const fields = [
  { name: 'name', label: 'Nome', required: true },
  { name: 'sku', label: 'SKU', omitWhenEmpty: true },
  { name: 'category', label: 'Categoria' },
  { name: 'unit', label: 'Unidade' },
  { name: 'quantity', label: 'Quantidade', type: 'number' },
  { name: 'minimum_quantity', label: 'Quantidade mínima', type: 'number' },
  {
    name: 'description',
    label: 'Descrição',
    type: 'textarea',
    fullWidth: true
  },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Ativo', value: 'active' },
      { label: 'Inativo', value: 'inactive' }
    ]
  }
]
</script>
