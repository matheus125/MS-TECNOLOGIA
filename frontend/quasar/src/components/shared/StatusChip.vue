<template>
  <BaseBadge :status="status" />
</template>

<script setup>
import BaseBadge from '@/components/prime/BaseBadge.vue'

defineProps({
  status: { type: String, default: 'active' }
})
</script>
