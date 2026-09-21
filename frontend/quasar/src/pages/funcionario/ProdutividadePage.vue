<template>
  <MetricsPage
    area="Área de Funcionários"
    title="Minha produtividade"
    :loader="productivityDashboard"
  />
</template>

<script setup>
import MetricsPage from '@/components/MetricsPage.vue'
import { productivityDashboard } from '@/services/api.js'
</script>
