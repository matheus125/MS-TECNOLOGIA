<template>
  <q-page padding>
    <div class="page-shell">
      <div class="q-mb-lg">
        <div class="text-overline text-primary">{{ area }}</div>
        <h1 class="text-h4 text-weight-bold q-my-xs">{{ title }}</h1>
        <p class="text-grey-7 q-ma-none">{{ description }}</p>
      </div>
      <slot>
        <EmptyState
          title="Estrutura pronta para expansão"
          :caption="description"
        />
      </slot>
    </div>
  </q-page>
</template>

<script setup>
import EmptyState from '@/components/shared/EmptyState.vue'

defineProps({
  area: { type: String, default: 'Sistema Interno' },
  title: { type: String, required: true },
  description: {
    type: String,
    default:
      'Tela base preparada para receber regras e componentes específicos.'
  }
})
</script>
