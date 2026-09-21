<template>
  <PTreeTable :value="nodes" table-style="min-width: 50rem">
    <PColumn field="label" header="Nome" expander />
    <PColumn field="type" header="Tipo" />
  </PTreeTable>
</template>

<script setup>
defineProps({
  nodes: { type: Array, default: () => [] }
})
</script>
