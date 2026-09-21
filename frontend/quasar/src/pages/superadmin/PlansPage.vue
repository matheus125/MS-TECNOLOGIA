<template>
  <ListPage
    area="Super Admin"
    title="Planos"
    description="Planos, limites e recursos disponíveis para comercialização SaaS."
    :loader="listPlans"
    :columns="columns"
    :fields="fields"
    :create-action="createPlan"
    :update-action="updatePlan"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { createPlan, listPlans, updatePlan } from '@/services/api.js'

const columns = [
  { name: 'name', label: 'Plano', field: 'name' },
  { name: 'price', label: 'Preço', field: 'price' },
  { name: 'billing_cycle', label: 'Ciclo', field: 'billing_cycle' },
  { name: 'max_users', label: 'Usuários', field: 'max_users' },
  { name: 'max_clients', label: 'Clientes', field: 'max_clients' },
  { name: 'status', label: 'Status', field: 'status' }
]

const fields = [
  { name: 'name', label: 'Nome', required: true },
  { name: 'price', label: 'Preço', type: 'money', required: true },
  {
    name: 'billing_cycle',
    label: 'Ciclo',
    type: 'select',
    options: ['monthly', 'quarterly', 'semiannual', 'annual'].map(value => ({
      label: value,
      value
    }))
  },
  { name: 'max_users', label: 'Limite usuários', type: 'number' },
  { name: 'max_clients', label: 'Limite clientes', type: 'number' },
  { name: 'max_storage_mb', label: 'Storage MB', type: 'number' },
  { name: 'max_tickets_per_month', label: 'Chamados/mês', type: 'number' },
  { name: 'trial_days', label: 'Dias trial', type: 'number' },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: ['active', 'inactive', 'archived'].map(value => ({
      label: value,
      value
    }))
  },
  { name: 'description', label: 'Descrição', type: 'textarea', fullWidth: true }
]
</script>
