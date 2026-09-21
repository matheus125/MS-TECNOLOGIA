<template>
  <q-card class="login-card">
    <q-card-section class="text-center">
      <img class="auth-logo" :src="logo" alt="MS Soluções em Tecnologia" />
      <h1 class="text-h5 text-weight-bold q-mb-xs">{{ title }}</h1>
      <p class="text-body2 text-grey-7 q-ma-none">{{ subtitle }}</p>
    </q-card-section>

    <slot />
  </q-card>
</template>

<script setup>
import logo from '@/assets/branding/ms-logo.png'

defineProps({
  title: { type: String, default: 'Área administrativa' },
  subtitle: { type: String, default: 'MS Soluções em Tecnologia' }
})
</script>
