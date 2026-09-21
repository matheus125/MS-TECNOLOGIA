<template>
  <ListPage
    area="Área Administrativa"
    title="Logs de automação"
    :loader="listAutomationLogs"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listAutomationLogs } from '@/services/api.js'

const columns = [
  { name: 'automation_rule_id', label: 'Regra', field: 'automation_rule_id' },
  { name: 'status', label: 'Status', field: 'status' },
  { name: 'message', label: 'Mensagem', field: 'message' },
  { name: 'executed_at', label: 'Executado em', field: 'executed_at' }
]
</script>
