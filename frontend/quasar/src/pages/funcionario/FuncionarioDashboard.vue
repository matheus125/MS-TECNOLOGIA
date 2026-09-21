<template>
  <DashboardSummary
    area="Área de Funcionários"
    title="Dashboard do funcionário"
    :cards="cards"
  />
</template>

<script setup>
import DashboardSummary from '@/components/DashboardSummary.vue'

const cards = [
  { key: 'minhas_tarefas_pendentes', label: 'Tarefas pendentes', icon: 'task' },
  {
    key: 'minhas_tarefas_em_andamento',
    label: 'Em andamento',
    icon: 'pending_actions'
  },
  { key: 'tarefas_vencidas', label: 'Tarefas vencidas', icon: 'warning' },
  {
    key: 'meus_chamados_atribuidos',
    label: 'Chamados atribuídos',
    icon: 'assignment_ind'
  },
  { key: 'comunicados_recentes', label: 'Comunicados', icon: 'campaign' }
]
</script>
