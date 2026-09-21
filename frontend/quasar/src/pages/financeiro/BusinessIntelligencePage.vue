<template>
  <MetricsPage
    area="Área Financeira"
    title="BI financeiro"
    :loader="businessIntelligence"
  />
</template>

<script setup>
import MetricsPage from '@/components/MetricsPage.vue'
import { businessIntelligence } from '@/services/api.js'
</script>
