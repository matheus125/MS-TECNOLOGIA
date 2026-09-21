<template>
  <ListPage
    area="Área de Funcionários"
    title="Minhas tarefas"
    :loader="listEmployeeTasks"
    :columns="columns"
    :fields="fields"
    :update-action="updateEmployeeTask"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listEmployeeTasks, updateEmployeeTask } from '@/services/api.js'

const columns = [
  { name: 'title', label: 'Título', field: 'title', align: 'left' },
  { name: 'priority', label: 'Prioridade', field: 'priority', align: 'left' },
  { name: 'due_date', label: 'Prazo', field: 'due_date', align: 'left' },
  { name: 'status', label: 'Status', field: 'status', align: 'left' }
]

const fields = [
  { name: 'employee_id', label: 'ID do funcionário', type: 'number' },
  { name: 'title', label: 'Título', required: true, fullWidth: true },
  {
    name: 'description',
    label: 'Descrição',
    type: 'textarea',
    fullWidth: true
  },
  { name: 'due_date', label: 'Prazo', type: 'date' },
  {
    name: 'priority',
    label: 'Prioridade',
    type: 'select',
    options: [
      { label: 'Baixa', value: 'low' },
      { label: 'Média', value: 'medium' },
      { label: 'Alta', value: 'high' },
      { label: 'Urgente', value: 'urgent' }
    ]
  },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Pendente', value: 'pending' },
      { label: 'Em andamento', value: 'in_progress' },
      { label: 'Concluída', value: 'completed' },
      { label: 'Cancelada', value: 'cancelled' }
    ]
  }
]
</script>
