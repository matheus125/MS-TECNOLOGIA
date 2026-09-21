<template>
  <PFileUpload
    mode="advanced"
    name="files[]"
    :multiple="multiple"
    custom-upload
  >
    <template #empty>
      <span>Arraste arquivos para enviar.</span>
    </template>
  </PFileUpload>
</template>

<script setup>
defineProps({
  multiple: { type: Boolean, default: true }
})
</script>
