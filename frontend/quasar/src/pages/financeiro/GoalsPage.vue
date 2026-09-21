<template>
  <ListPage
    area="Área Financeira"
    title="Metas"
    :loader="listGoals"
    :columns="columns"
    :fields="fields"
    :create-action="createGoal"
    :update-action="updateGoal"
    :default-values="{ type: 'financial', status: 'active', current_value: 0 }"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { createGoal, listGoals, updateGoal } from '@/services/api.js'

const columns = [
  { name: 'type', label: 'Tipo', field: 'type' },
  { name: 'title', label: 'Meta', field: 'title' },
  { name: 'target_value', label: 'Alvo', field: 'target_value' },
  { name: 'current_value', label: 'Atual', field: 'current_value' },
  { name: 'status', label: 'Status', field: 'status' }
]
const fields = [
  { name: 'user_id', label: 'ID usuário', type: 'number', omitWhenEmpty: true },
  {
    name: 'type',
    label: 'Tipo',
    type: 'select',
    options: ['sales', 'support', 'financial', 'operational'].map(value => ({
      label: value,
      value
    }))
  },
  { name: 'title', label: 'Título', required: true },
  { name: 'target_value', label: 'Alvo', type: 'number', required: true },
  { name: 'current_value', label: 'Atual', type: 'number' },
  { name: 'start_date', label: 'Início', type: 'date', omitWhenEmpty: true },
  { name: 'end_date', label: 'Fim', type: 'date', omitWhenEmpty: true },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: ['active', 'completed', 'expired', 'cancelled'].map(value => ({
      label: value,
      value
    }))
  }
]
</script>
