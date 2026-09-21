<template>
  <AreaPage :area="area" :title="title" :description="description">
    <LoadingState v-if="loading" />
    <q-banner v-else-if="error" class="bg-red-1 text-red-9" rounded>{{
      error
    }}</q-banner>
    <div v-else class="row q-col-gutter-md">
      <div
        v-for="item in items"
        :key="item.key"
        class="col-12 col-sm-6 col-md-4"
      >
        <DashboardCard
          :label="item.label"
          :value="summary[item.key] ?? 0"
          :icon="item.icon"
          :tone="item.tone"
        />
      </div>
    </div>
  </AreaPage>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import AreaPage from './AreaPage.vue'
import DashboardCard from '@/components/quasar/DashboardCard.vue'
import LoadingState from '@/components/shared/LoadingState.vue'
import { dashboard } from '@/services/api.js'

const props = defineProps({
  area: { type: String, required: true },
  title: { type: String, required: true },
  description: { type: String, default: 'Indicadores principais da área.' },
  cards: { type: Array, default: () => [] }
})

const loading = ref(false)
const error = ref('')
const summary = ref({})
const items = computed(() => props.cards)

onMounted(async () => {
  loading.value = true
  try {
    const response = await dashboard()
    summary.value = response.data.summary || {}
  } catch (err) {
    error.value = err.message || 'Não foi possível carregar o dashboard.'
  } finally {
    loading.value = false
  }
})
</script>
