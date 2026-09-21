<template>
  <PDialog
    :visible="modelValue"
    modal
    :header="title"
    :style="{ width }"
    @update:visible="$emit('update:modelValue', $event)"
  >
    <slot />
  </PDialog>
</template>

<script setup>
defineProps({
  modelValue: { type: Boolean, default: false },
  title: { type: String, default: 'Detalhes' },
  width: { type: String, default: 'min(92vw, 720px)' }
})

defineEmits(['update:modelValue'])
</script>
