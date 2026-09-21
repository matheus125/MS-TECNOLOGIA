<template>
  <DashboardSummary
    area="Área do Cliente"
    title="Dashboard do cliente"
    :cards="cards"
  />
</template>

<script setup>
import DashboardSummary from '@/components/DashboardSummary.vue'

const cards = [
  {
    key: 'meus_servicos_ativos',
    label: 'Serviços ativos',
    icon: 'work'
  },
  {
    key: 'meus_chamados_abertos',
    label: 'Chamados abertos',
    icon: 'confirmation_number'
  },
  {
    key: 'minhas_faturas_pendentes',
    label: 'Faturas pendentes',
    icon: 'receipt_long'
  },
  {
    key: 'meus_contratos_ativos',
    label: 'Contratos ativos',
    icon: 'description'
  },
  { key: 'meus_documentos', label: 'Documentos', icon: 'folder' }
]
</script>
