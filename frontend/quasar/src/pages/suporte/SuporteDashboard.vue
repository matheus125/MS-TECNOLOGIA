<template>
  <DashboardSummary
    area="Área de Suporte"
    title="Dashboard de suporte"
    :cards="cards"
  />
</template>

<script setup>
import DashboardSummary from '@/components/DashboardSummary.vue'

const cards = [
  {
    key: 'chamados_abertos',
    label: 'Chamados abertos',
    icon: 'confirmation_number'
  },
  {
    key: 'chamados_atribuidos',
    label: 'Atribuídos a mim',
    icon: 'assignment_ind'
  },
  { key: 'chamados_urgentes', label: 'Urgentes', icon: 'priority_high' },
  {
    key: 'chamados_aguardando_cliente',
    label: 'Aguardando cliente',
    icon: 'hourglass_top'
  }
]
</script>
