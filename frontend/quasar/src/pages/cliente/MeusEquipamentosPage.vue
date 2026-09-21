<template>
  <ListPage
    area="Área do Cliente"
    title="Meus Equipamentos"
    :loader="listClientEquipments"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listClientEquipments } from '@/services/api.js'

const columns = [
  { name: 'name', label: 'Equipamento', field: 'name' },
  { name: 'brand', label: 'Marca', field: 'brand' },
  { name: 'model', label: 'Modelo', field: 'model' },
  { name: 'serial_number', label: 'Série', field: 'serial_number' },
  { name: 'warranty_until', label: 'Garantia', field: 'warranty_until' },
  { name: 'status', label: 'Status', field: 'status' }
]
</script>
