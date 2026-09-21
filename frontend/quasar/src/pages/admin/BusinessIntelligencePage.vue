<template>
  <MetricsPage
    area="Área Administrativa"
    title="BI gerencial"
    :loader="businessIntelligence"
  />
</template>

<script setup>
import MetricsPage from '@/components/MetricsPage.vue'
import { businessIntelligence } from '@/services/api.js'
</script>
