<template>
  <q-form class="q-gutter-md" @submit="$emit('submit')">
    <slot />
  </q-form>
</template>

<script setup>
defineEmits(['submit'])
</script>
