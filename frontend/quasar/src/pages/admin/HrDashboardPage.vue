<template>
  <MetricsPage
    area="Área Administrativa"
    title="Dashboard RH"
    :loader="hrDashboard"
  />
</template>

<script setup>
import MetricsPage from '@/components/MetricsPage.vue'
import { hrDashboard } from '@/services/api.js'
</script>
