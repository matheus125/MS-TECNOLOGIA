<template>
  <AreaPage :area="area" :title="title" :description="description">
    <div class="row q-col-gutter-md">
      <div
        v-for="(value, key) in metrics"
        :key="key"
        class="col-12 col-sm-6 col-md-3"
      >
        <q-card flat bordered>
          <q-card-section>
            <div class="text-caption text-grey-7">{{ labelFor(key) }}</div>
            <div class="text-h5 text-primary q-mt-xs">{{ value }}</div>
          </q-card-section>
        </q-card>
      </div>
    </div>
  </AreaPage>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import AreaPage from '@/components/AreaPage.vue'

const props = defineProps({
  area: { type: String, required: true },
  title: { type: String, required: true },
  description: { type: String, default: 'Indicadores atualizados pela API.' },
  loader: { type: Function, required: true }
})

const metrics = ref({})

onMounted(async () => {
  const response = await props.loader()
  metrics.value = response.data || {}
})

function labelFor(key) {
  return String(key)
    .replaceAll('_', ' ')
    .replace(/^\w/, value => value.toUpperCase())
}
</script>
