<template>
  <q-banner rounded class="bg-red-1 text-red-9">
    <template #avatar>
      <q-icon name="error_outline" />
    </template>
    {{ message }}
  </q-banner>
</template>

<script setup>
defineProps({
  message: { type: String, default: 'Não foi possível carregar os dados.' }
})
</script>
