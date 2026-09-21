<template>
  <AppDrawer
    :model-value="modelValue"
    :mini="mini"
    :area-label="areaLabel"
    :items="items"
    :unauthorized="unauthorized"
    @update:model-value="$emit('update:modelValue', $event)"
    @toggle-mini="$emit('toggle-mini')"
  />
</template>

<script setup>
import AppDrawer from './AppDrawer.vue'

defineProps({
  modelValue: { type: Boolean, default: false },
  mini: { type: Boolean, default: false },
  areaLabel: { type: String, default: 'Sistema Interno' },
  items: { type: Array, default: () => [] },
  unauthorized: { type: Boolean, default: false }
})

defineEmits(['update:modelValue', 'toggle-mini'])
</script>
