<template>
  <q-header elevated class="app-topbar bg-white">
    <q-toolbar :class="{ 'app-topbar__toolbar--sidebar': !drawerMini }">
      <q-btn
        flat
        dense
        round
        icon="menu"
        aria-label="Menu"
        @click="$emit('toggle-drawer')"
      />

      <q-toolbar-title>
        <div>MS Tecnologia</div>
        <div class="text-caption text-grey-7">{{ areaLabel }}</div>
      </q-toolbar-title>

      <NotificationBell />

      <q-btn
        flat
        icon="logout"
        label="Sair"
        :loading="leaving"
        @click="$emit('logout')"
      />
    </q-toolbar>
  </q-header>
</template>

<script setup>
import NotificationBell from './NotificationBell.vue'

defineProps({
  areaLabel: { type: String, default: 'Sistema Interno' },
  drawerMini: { type: Boolean, default: false },
  leaving: { type: Boolean, default: false }
})

defineEmits(['toggle-drawer', 'logout'])
</script>
