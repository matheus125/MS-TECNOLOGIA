<template>
  <AreaPage
    area="Área Administrativa"
    title="Relatórios Operacionais"
    description="Indicadores e bases exportáveis de agenda, OS, equipamentos e estoque."
  >
    <div class="row q-col-gutter-md">
      <div v-for="report in reports" :key="report.type" class="col-12 col-md-6">
        <q-card flat bordered>
          <q-card-section>
            <div class="text-subtitle1 text-weight-medium">{{
              report.title
            }}</div>
            <div class="text-caption text-grey-7">{{ report.description }}</div>
          </q-card-section>
          <q-card-actions align="right">
            <q-btn
              flat
              color="primary"
              label="Carregar"
              :loading="loading === report.type"
              @click="load(report.type)"
            />
          </q-card-actions>
        </q-card>
      </div>
    </div>

    <BaseDataTable
      class="q-mt-lg"
      :rows="rows"
      :columns="columns"
      :loading="Boolean(loading)"
      title="Resultado"
    />
  </AreaPage>
</template>

<script setup>
import { ref } from 'vue'
import AreaPage from '@/components/AreaPage.vue'
import BaseDataTable from '@/components/prime/BaseDataTable.vue'
import { operationalReport } from '@/services/api.js'

const loading = ref('')
const rows = ref([])
const columns = ref([])

const reports = [
  {
    type: 'service-orders',
    title: 'Ordens de serviço',
    description: 'OS por período, cliente, funcionário e status.'
  },
  {
    type: 'equipments',
    title: 'Equipamentos',
    description: 'Equipamentos por cliente, status e garantia.'
  },
  {
    type: 'stock',
    title: 'Estoque',
    description: 'Itens em estoque e mínimos operacionais.'
  },
  {
    type: 'appointments',
    title: 'Agenda',
    description: 'Visitas e atendimentos agendados.'
  }
]

async function load(type) {
  loading.value = type
  try {
    const response = await operationalReport(type)
    rows.value = response.data?.rows || response.data?.items || []
    columns.value = Object.keys(rows.value[0] || {}).map(key => ({
      name: key,
      label: key,
      field: key
    }))
  } finally {
    loading.value = ''
  }
}
</script>
