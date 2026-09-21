<template>
  <AreaPage
    area="Manutenção"
    title="Logs de Erro"
    description="Arquivos de log recentes do Laravel para revisão administrativa."
  >
    <BaseDataTable
      :rows="rows"
      :columns="columns"
      title="Logs"
      :loading="loading"
    />
  </AreaPage>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import AreaPage from '@/components/AreaPage.vue'
import BaseDataTable from '@/components/prime/BaseDataTable.vue'
import { maintenanceLogs } from '@/services/api.js'

const rows = ref([])
const loading = ref(false)
const columns = [
  { name: 'file', label: 'Arquivo', field: 'file' },
  { name: 'size', label: 'Tamanho', field: 'size' },
  { name: 'updated_at', label: 'Atualizado em', field: 'updated_at' }
]

onMounted(async () => {
  loading.value = true
  const response = await maintenanceLogs()
  rows.value = response.data?.laravel || []
  loading.value = false
})
</script>
