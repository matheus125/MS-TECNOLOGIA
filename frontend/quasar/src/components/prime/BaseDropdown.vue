<template>
  <PSelect
    :model-value="modelValue"
    :options="options"
    option-label="label"
    option-value="value"
    fluid
    @update:model-value="$emit('update:modelValue', $event)"
  />
</template>

<script setup>
defineProps({
  modelValue: { type: [String, Number, null], default: null },
  options: { type: Array, default: () => [] }
})

defineEmits(['update:modelValue'])
</script>
