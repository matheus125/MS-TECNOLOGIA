<template>
  <AreaPage
    area="Área Financeira"
    title="Serviços recorrentes"
    description="Controle de cobranças mensais e geração manual de faturas recorrentes."
  >
    <div class="row justify-end q-mb-md">
      <q-btn
        unelevated
        color="primary"
        icon="receipt_long"
        label="Gerar faturas"
        :loading="generating"
        @click="generate"
      />
    </div>

    <ListPage
      area="Área Financeira"
      title="Serviços recorrentes"
      :loader="listRecurringServices"
      :columns="columns"
      :fields="fields"
      :create-action="createRecurringService"
      :update-action="updateRecurringService"
      :remove-action="deleteRecurringService"
      :default-values="{ status: 'active' }"
      :lookup-loaders="{ clients: listClients, projects: listServiceProjects }"
    />
  </AreaPage>
</template>

<script setup>
import { ref } from 'vue'
import { useQuasar } from 'quasar'
import AreaPage from '@/components/AreaPage.vue'
import ListPage from '@/components/ListPage.vue'
import {
  createRecurringService,
  deleteRecurringService,
  generateRecurringInvoices,
  listRecurringServices,
  listClients,
  listServiceProjects,
  updateRecurringService
} from '@/services/api.js'

const $q = useQuasar()
const generating = ref(false)

const columns = [
  { name: 'id', label: '#', field: 'id', align: 'left' },
  { name: 'client', label: 'Cliente', field: 'client.name', align: 'left' },
  {
    name: 'description',
    label: 'Descrição',
    field: 'description',
    align: 'left'
  },
  {
    name: 'monthly_value',
    label: 'Valor mensal',
    field: 'monthly_value',
    align: 'left'
  },
  { name: 'billing_day', label: 'Dia', field: 'billing_day', align: 'left' },
  {
    name: 'next_billing_date',
    label: 'Próxima cobrança',
    field: 'next_billing_date',
    align: 'left'
  },
  { name: 'status', label: 'Status', field: 'status', align: 'left' }
]

const fields = [
  { name: 'client_id', label: 'Cliente', type: 'lookup', lookup: 'clients' },
  {
    name: 'service_project_id',
    label: 'Projeto/serviço',
    type: 'lookup',
    lookup: 'projects',
    omitWhenEmpty: true
  },
  { name: 'description', label: 'Descrição', fullWidth: true },
  { name: 'monthly_value', label: 'Valor mensal', type: 'number' },
  { name: 'billing_day', label: 'Dia de cobrança', type: 'number' },
  { name: 'next_billing_date', label: 'Próxima cobrança', type: 'date' },
  {
    name: 'status',
    label: 'Status',
    type: 'select',
    options: [
      { label: 'Ativo', value: 'active' },
      { label: 'Pausado', value: 'paused' },
      { label: 'Cancelado', value: 'cancelled' }
    ]
  }
]

async function generate() {
  generating.value = true
  try {
    const response = await generateRecurringInvoices()
    $q.notify({
      type: 'positive',
      message: `${response.data?.length || 0} fatura(s) processada(s).`
    })
  } catch (error) {
    $q.notify({ type: 'negative', message: error.message })
  } finally {
    generating.value = false
  }
}
</script>
