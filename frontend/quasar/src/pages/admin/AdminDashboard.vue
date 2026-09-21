<template>
  <DashboardSummary
    area="Área Administrativa"
    title="Dashboard administrativo"
    :cards="cards"
  />
</template>

<script setup>
import DashboardSummary from '@/components/DashboardSummary.vue'

const cards = [
  {
    key: 'clientes_ativos',
    label: 'Clientes ativos',
    icon: 'groups',
    tone: 'primary'
  },
  {
    key: 'clientes_inativos',
    label: 'Clientes inativos',
    icon: 'person_off',
    tone: 'grey-7'
  },
  {
    key: 'total_usuarios',
    label: 'Usuários',
    icon: 'manage_accounts',
    tone: 'primary'
  },
  {
    key: 'total_funcionarios',
    label: 'Funcionários',
    icon: 'badge',
    tone: 'primary'
  },
  {
    key: 'servicos_ativos',
    label: 'Serviços ativos',
    icon: 'work',
    tone: 'primary'
  },
  {
    key: 'contratos_vencendo',
    label: 'Contratos vencendo',
    icon: 'description',
    tone: 'warning'
  },
  {
    key: 'chamados_abertos',
    label: 'Chamados abertos',
    icon: 'support_agent',
    tone: 'primary'
  },
  {
    key: 'chamados_urgentes',
    label: 'Chamados urgentes',
    icon: 'priority_high',
    tone: 'negative'
  },
  {
    key: 'faturas_pendentes',
    label: 'Faturas pendentes',
    icon: 'receipt_long',
    tone: 'warning'
  },
  {
    key: 'faturas_vencidas',
    label: 'Faturas vencidas',
    icon: 'warning',
    tone: 'negative'
  },
  {
    key: 'receita_mes',
    label: 'Receita do mês',
    icon: 'paid',
    tone: 'primary'
  },
  {
    key: 'total_em_aberto',
    label: 'Receita em aberto',
    icon: 'account_balance_wallet',
    tone: 'warning'
  },
  {
    key: 'tarefas_vencidas',
    label: 'Tarefas vencidas',
    icon: 'event_busy',
    tone: 'negative'
  },
  {
    key: 'backups_recentes',
    label: 'Backups recentes',
    icon: 'backup',
    tone: 'primary'
  }
]
</script>
