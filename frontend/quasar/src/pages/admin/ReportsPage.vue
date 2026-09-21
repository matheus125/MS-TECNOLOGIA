<template>
  <AreaPage
    area="Área Administrativa"
    title="Relatórios"
    description="Indicadores iniciais de clientes, chamados, faturas, pagamentos e tarefas."
  >
    <q-card flat bordered class="q-pa-md q-mb-md">
      <div class="row q-col-gutter-md items-end">
        <div class="col-12 col-md-3">
          <q-input
            v-model="filters.date_from"
            outlined
            type="date"
            label="Data inicial"
          />
        </div>
        <div class="col-12 col-md-3">
          <q-input
            v-model="filters.date_to"
            outlined
            type="date"
            label="Data final"
          />
        </div>
        <div class="col-12 col-md-3">
          <q-input v-model="filters.status" outlined label="Status" />
        </div>
        <div class="col-12 col-md-3">
          <q-btn
            unelevated
            color="primary"
            icon="search"
            label="Filtrar"
            :loading="loading"
            @click="loadReports"
          />
        </div>
      </div>
    </q-card>

    <div class="row q-col-gutter-sm q-mb-md">
      <div
        v-for="exportItem in exportItems"
        :key="exportItem.type"
        class="col-auto"
      >
        <q-btn
          outline
          color="primary"
          icon="download"
          :label="exportItem.label"
          @click="openExport(exportItem.type)"
        />
      </div>
    </div>

    <LoadingState v-if="loading" />
    <ErrorState v-else-if="error" :message="error" />

    <div v-else class="row q-col-gutter-md">
      <div
        v-for="card in cards"
        :key="card.label"
        class="col-12 col-sm-6 col-md-4"
      >
        <DashboardCard
          :label="card.label"
          :value="card.value"
          :icon="card.icon"
        />
      </div>
    </div>
  </AreaPage>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import AreaPage from '@/components/AreaPage.vue'
import DashboardCard from '@/components/quasar/DashboardCard.vue'
import ErrorState from '@/components/shared/ErrorState.vue'
import LoadingState from '@/components/shared/LoadingState.vue'
import { exportReport, reports } from '@/services/api.js'

const filters = reactive({
  date_from: '',
  date_to: '',
  status: ''
})
const loading = ref(false)
const error = ref('')
const data = ref({})

const cards = computed(() => [
  {
    label: 'Clientes ativos',
    value: data.value.clientes?.ativos ?? 0,
    icon: 'groups'
  },
  {
    label: 'Clientes inativos',
    value: data.value.clientes?.inativos ?? 0,
    icon: 'person_off'
  },
  {
    label: 'Faturas pendentes',
    value: data.value.faturas?.pendentes ?? 0,
    icon: 'receipt_long'
  },
  {
    label: 'Faturas vencidas',
    value: data.value.faturas?.vencidas ?? 0,
    icon: 'warning'
  },
  {
    label: 'Total em aberto',
    value: data.value.faturas?.total_em_aberto ?? 0,
    icon: 'account_balance_wallet'
  },
  {
    label: 'Pagamentos no período',
    value: data.value.pagamentos_por_periodo ?? 0,
    icon: 'paid'
  }
])

const exportItems = [
  { type: 'clients', label: 'Clientes CSV' },
  { type: 'tickets', label: 'Chamados CSV' },
  { type: 'invoices', label: 'Faturas CSV' },
  { type: 'payments', label: 'Pagamentos CSV' },
  { type: 'contracts', label: 'Contratos CSV' },
  { type: 'services', label: 'Serviços CSV' },
  { type: 'tasks', label: 'Tarefas CSV' },
  { type: 'logs', label: 'Logs CSV' }
]

onMounted(loadReports)

async function loadReports() {
  loading.value = true
  error.value = ''
  try {
    const response = await reports(filters)
    data.value = response.data || {}
  } catch (err) {
    error.value = err.message || 'Não foi possível carregar os relatórios.'
  } finally {
    loading.value = false
  }
}

async function openExport(type) {
  await exportReport(type, filters)
}
</script>
