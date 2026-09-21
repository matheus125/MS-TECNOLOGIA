<template>
  <q-table
    flat
    bordered
    :rows="rows"
    :columns="columns"
    row-key="id"
    :loading="loading"
    :rows-per-page-options="[10, 20, 50]"
  >
    <template #body-cell-status="props">
      <q-td :props="props">
        <StatusBadge :status="props.value" />
      </q-td>
    </template>
  </q-table>
</template>

<script setup>
import StatusBadge from './StatusBadge.vue'

defineProps({
  rows: { type: Array, default: () => [] },
  columns: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false }
})
</script>
