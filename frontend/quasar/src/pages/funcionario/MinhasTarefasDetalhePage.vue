<template>
  <ListPage
    area="Área de Funcionários"
    title="Detalhe de tarefas"
    :loader="listEmployeeTasks"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listEmployeeTasks } from '@/services/api.js'

const columns = [
  { name: 'title', label: 'Tarefa', field: 'title' },
  { name: 'status', label: 'Status', field: 'status' },
  { name: 'priority', label: 'Prioridade', field: 'priority' },
  { name: 'due_date', label: 'Prazo', field: 'due_date' }
]
</script>
