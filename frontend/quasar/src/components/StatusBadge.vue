<template>
  <q-badge :color="color" :label="status" />
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  status: { type: String, default: 'active' }
})

const color = computed(() => {
  const colors = {
    active: 'positive',
    inactive: 'grey',
    blocked: 'negative',
    open: 'primary',
    in_progress: 'warning',
    waiting_client: 'orange',
    resolved: 'positive',
    closed: 'grey',
    pending: 'warning',
    paid: 'positive',
    overdue: 'negative',
    completed: 'positive',
    cancelled: 'grey'
  }

  return colors[props.status] || 'primary'
})
</script>
