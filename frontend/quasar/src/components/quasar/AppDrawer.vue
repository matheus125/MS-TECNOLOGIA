<template>
  <q-drawer
    :model-value="modelValue"
    :mini="mini"
    :width="272"
    :mini-width="78"
    :mini-to-overlay="mini"
    class="app-sidebar"
    show-if-above
    @update:model-value="$emit('update:modelValue', $event)"
  >
    <AppMenu
      :area-label="areaLabel"
      :items="items"
      :mini="mini"
      :unauthorized="unauthorized"
      @toggle-mini="$emit('toggle-mini')"
    />
  </q-drawer>
</template>

<script setup>
import AppMenu from './AppMenu.vue'

defineProps({
  modelValue: { type: Boolean, default: false },
  mini: { type: Boolean, default: false },
  areaLabel: { type: String, default: 'Sistema Interno' },
  items: { type: Array, default: () => [] },
  unauthorized: { type: Boolean, default: false }
})

defineEmits(['update:modelValue', 'toggle-mini'])
</script>
