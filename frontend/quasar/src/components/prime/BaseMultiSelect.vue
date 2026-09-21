<template>
  <PMultiSelect
    :model-value="modelValue"
    :options="options"
    option-label="label"
    option-value="value"
    display="chip"
    fluid
    @update:model-value="$emit('update:modelValue', $event)"
  />
</template>

<script setup>
defineProps({
  modelValue: { type: Array, default: () => [] },
  options: { type: Array, default: () => [] }
})

defineEmits(['update:modelValue'])
</script>
