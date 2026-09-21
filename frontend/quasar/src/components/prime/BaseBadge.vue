<template>
  <PTag :value="label" :severity="severity" rounded />
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  status: { type: String, default: 'active' },
  label: { type: String, default: '' }
})

const severity = computed(() => {
  const map = {
    active: 'success',
    inactive: 'secondary',
    blocked: 'danger',
    open: 'info',
    in_progress: 'warn',
    waiting_client: 'warn',
    resolved: 'success',
    closed: 'secondary',
    pending: 'warn',
    paid: 'success',
    overdue: 'danger',
    completed: 'success',
    cancelled: 'secondary'
  }

  return map[props.status] || 'info'
})

const label = computed(() => props.label || props.status)
</script>
