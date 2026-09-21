<template>
  <PDatePicker
    :model-value="modelValue"
    show-icon
    fluid
    @update:model-value="$emit('update:modelValue', $event)"
  />
</template>

<script setup>
defineProps({
  modelValue: { type: [Date, String, null], default: null }
})

defineEmits(['update:modelValue'])
</script>
