<template>
  <ListPage
    area="Área de Funcionários"
    title="Meus benefícios"
    :loader="listEmployeeBenefits"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listEmployeeBenefits } from '@/services/api.js'

const columns = [
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'description', label: 'Descrição', field: 'description' },
  { name: 'amount', label: 'Valor', field: 'amount' },
  { name: 'status', label: 'Status', field: 'status' }
]
</script>
