<template>
  <q-card flat bordered class="dashboard-card">
    <q-card-section class="row items-center no-wrap">
      <q-icon :name="icon" :color="tone" size="32px" class="q-mr-md" />
      <div>
        <div class="text-caption text-grey-7">{{ label }}</div>
        <div class="text-h5 text-weight-bold">{{ value }}</div>
      </div>
    </q-card-section>
  </q-card>
</template>

<script setup>
defineProps({
  label: { type: String, required: true },
  value: { type: [String, Number], default: 0 },
  icon: { type: String, default: 'analytics' },
  tone: { type: String, default: 'primary' }
})
</script>
