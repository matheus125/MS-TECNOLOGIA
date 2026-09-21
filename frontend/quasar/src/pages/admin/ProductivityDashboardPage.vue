<template>
  <MetricsPage
    area="Área Administrativa"
    title="Produtividade"
    :loader="productivityDashboard"
  />
</template>

<script setup>
import MetricsPage from '@/components/MetricsPage.vue'
import { productivityDashboard } from '@/services/api.js'
</script>
