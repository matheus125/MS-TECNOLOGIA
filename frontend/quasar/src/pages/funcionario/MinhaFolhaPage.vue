<template>
  <ListPage
    area="Área de Funcionários"
    title="Minha folha"
    :loader="listPayrolls"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listPayrolls } from '@/services/api.js'

const columns = [
  { name: 'reference_month', label: 'Referência', field: 'reference_month' },
  { name: 'base_salary', label: 'Base', field: 'base_salary' },
  { name: 'net_salary', label: 'Líquido', field: 'net_salary' },
  { name: 'status', label: 'Status', field: 'status' }
]
</script>
