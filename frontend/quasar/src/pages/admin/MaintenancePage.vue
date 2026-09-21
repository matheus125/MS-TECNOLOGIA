<template>
  <AreaPage
    area="Manutenção"
    title="Painel de Manutenção"
    description="Cache, backup manual, ambiente e informações operacionais."
  >
    <div class="row q-col-gutter-md q-mb-md">
      <div class="col-12 col-md-4">
        <DashboardCard
          label="Ambiente"
          :value="status.environment || '-'"
          icon="dns"
        />
      </div>
      <div class="col-12 col-md-4">
        <DashboardCard label="Queue" :value="status.queue || '-'" icon="sync" />
      </div>
      <div class="col-12 col-md-4">
        <DashboardCard
          label="Storage MB"
          :value="status.storage_mb || '-'"
          icon="storage"
        />
      </div>
    </div>
    <div class="row q-gutter-sm">
      <q-btn
        color="primary"
        icon="cleaning_services"
        label="Limpar cache"
        @click="clearCache"
      />
      <q-btn
        color="secondary"
        icon="backup"
        label="Rodar backup"
        @click="backup"
      />
    </div>
  </AreaPage>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { useQuasar } from 'quasar'
import AreaPage from '@/components/AreaPage.vue'
import DashboardCard from '@/components/quasar/DashboardCard.vue'
import {
  clearMaintenanceCache,
  maintenanceStatus,
  runMaintenanceBackup
} from '@/services/api.js'

const $q = useQuasar()
const status = ref({})

onMounted(load)

async function load() {
  const response = await maintenanceStatus()
  status.value = response.data || {}
}

async function clearCache() {
  await clearMaintenanceCache()
  $q.notify({ type: 'positive', message: 'Cache limpo.' })
}

async function backup() {
  await runMaintenanceBackup()
  $q.notify({ type: 'positive', message: 'Backup registrado.' })
}
</script>
