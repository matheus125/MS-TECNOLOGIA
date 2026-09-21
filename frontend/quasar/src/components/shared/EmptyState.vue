<template>
  <q-card flat bordered class="q-pa-lg text-center text-grey-7">
    <q-icon :name="icon" size="42px" class="q-mb-sm" />
    <div class="text-subtitle1">{{ title }}</div>
    <div class="text-caption">{{ caption }}</div>
  </q-card>
</template>

<script setup>
defineProps({
  title: { type: String, default: 'Nenhum registro encontrado' },
  caption: {
    type: String,
    default: 'Os dados aparecerão aqui quando forem cadastrados.'
  },
  icon: { type: String, default: 'inbox' }
})
</script>
