<template>
  <AreaPage
    area="Manutenção"
    title="Saúde do Sistema"
    description="Status operacional do backend e serviços essenciais."
  >
    <div class="row q-col-gutter-md">
      <div v-for="(value, key) in health" :key="key" class="col-12 col-md-4">
        <DashboardCard
          :label="key"
          :value="formatValue(value)"
          icon="monitor_heart"
        />
      </div>
    </div>
  </AreaPage>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import AreaPage from '@/components/AreaPage.vue'
import DashboardCard from '@/components/quasar/DashboardCard.vue'
import { systemHealth } from '@/services/api.js'

const health = ref({})
onMounted(async () => {
  const response = await systemHealth()
  health.value = response.data || {}
})

function formatValue(value) {
  return typeof value === 'object' ? JSON.stringify(value) : String(value)
}
</script>
