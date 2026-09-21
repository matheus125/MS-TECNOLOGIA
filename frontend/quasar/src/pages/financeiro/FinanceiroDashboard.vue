<template>
  <DashboardSummary
    area="Área Financeira"
    title="Dashboard financeiro"
    :cards="cards"
  />
</template>

<script setup>
import DashboardSummary from '@/components/DashboardSummary.vue'

const cards = [
  {
    key: 'faturas_pendentes',
    label: 'Faturas pendentes',
    icon: 'receipt_long'
  },
  { key: 'faturas_pagas', label: 'Faturas pagas', icon: 'paid' },
  { key: 'faturas_vencidas', label: 'Faturas vencidas', icon: 'warning' },
  { key: 'total_recebido', label: 'Total recebido', icon: 'trending_up' },
  {
    key: 'total_em_aberto',
    label: 'Total em aberto',
    icon: 'account_balance_wallet'
  }
]
</script>
