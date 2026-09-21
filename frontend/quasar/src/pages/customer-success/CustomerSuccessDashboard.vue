<template>
  <AreaPage
    area="Customer Success"
    title="Dashboard CS"
    description="Acompanhamento de clientes, projetos, chamados, contratos e risco de churn."
  >
    <div v-if="error" class="q-mb-md">
      <q-banner rounded class="bg-red-1 text-negative">{{ error }}</q-banner>
    </div>
    <div v-if="loading" class="row q-col-gutter-md">
      <div v-for="item in 4" :key="item" class="col-12 col-md-3">
        <q-skeleton type="rect" height="96px" />
      </div>
    </div>
    <div v-else class="row q-col-gutter-md">
      <div class="col-12 col-md-3">
        <DashboardCard
          label="Contas CS"
          :value="summary.total_accounts ?? 0"
          icon="groups"
        />
      </div>
      <div class="col-12 col-md-3">
        <DashboardCard
          label="Em atenção/risco"
          :value="summary.at_risk ?? 0"
          icon="health_and_safety"
        />
      </div>
      <div class="col-12 col-md-3">
        <DashboardCard
          label="Renovações na janela"
          :value="summary.renewals_in_window ?? 0"
          icon="autorenew"
        />
      </div>
      <div class="col-12 col-md-3">
        <DashboardCard
          label="Churn derivado"
          :value="summary.churned ?? 0"
          icon="trending_down"
        />
      </div>
    </div>
    <q-card v-if="!loading" class="q-mt-lg">
      <q-card-section class="text-subtitle1"
        >Sinais recentes por conta</q-card-section
      >
      <q-list separator>
        <q-item v-for="item in accounts" :key="item.account.id">
          <q-item-section>
            <q-item-label>{{ item.account.client?.name }}</q-item-label>
            <q-item-label caption
              >{{ item.health.classification }} ·
              {{ item.signals.length }} sinal(is) ·
              {{ item.renewals.length }} renovação(ões)</q-item-label
            >
          </q-item-section>
          <q-item-section side>{{
            item.health.score ?? 'manual'
          }}</q-item-section>
        </q-item>
        <q-item v-if="!accounts.length"
          ><q-item-section>Nenhuma conta CS cadastrada.</q-item-section></q-item
        >
      </q-list>
    </q-card>
  </AreaPage>
</template>

<script setup>
import AreaPage from '@/components/AreaPage.vue'
import DashboardCard from '@/components/quasar/DashboardCard.vue'
import { onMounted, ref } from 'vue'
import { request } from '@/services/api.js'

const loading = ref(true)
const error = ref('')
const summary = ref({})
const accounts = ref([])

async function loadDashboard() {
  loading.value = true
  error.value = ''
  try {
    const response = await request('/customer-success/dashboard')
    summary.value = response.data?.summary || {}
    accounts.value = response.data?.accounts || []
  } catch (exception) {
    error.value = exception.message
  } finally {
    loading.value = false
  }
}

onMounted(loadDashboard)
</script>
