<template>
  <ListPage
    area="Super Admin"
    title="Pagamentos SaaS"
    description="Cobranças de assinatura do sistema."
    :loader="listSaasPayments"
    :columns="columns"
  />
</template>

<script setup>
import ListPage from '@/components/ListPage.vue'
import { listSaasPayments } from '@/services/api.js'

const columns = [
  { name: 'tenant_id', label: 'Empresa', field: 'tenant_id' },
  { name: 'amount', label: 'Valor', field: 'amount' },
  { name: 'due_date', label: 'Vencimento', field: 'due_date' },
  { name: 'paid_at', label: 'Pago em', field: 'paid_at' },
  { name: 'status', label: 'Status', field: 'status' }
]
</script>
