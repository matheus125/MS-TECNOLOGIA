<template>
  <MetricsPage
    area="Área Financeira"
    title="DRE simplificado"
    :loader="dreReport"
  />
</template>

<script setup>
import MetricsPage from '@/components/MetricsPage.vue'
import { dreReport } from '@/services/api.js'
</script>
