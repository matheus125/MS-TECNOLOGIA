<template>
  <q-layout view="lHh Lpr lFf">
    <AppTopbar
      :area-label="areaLabel"
      :drawer-mini="leftDrawerMini"
      :leaving="leaving"
      @toggle-drawer="toggleLeftDrawer"
      @logout="logoutUser"
    />

    <AppSidebar
      v-model="leftDrawerOpen"
      :mini="leftDrawerMini"
      :area-label="areaLabel"
      :items="menuItems"
      :unauthorized="Boolean($route.query.unauthorized)"
      @toggle-mini="leftDrawerMini = !leftDrawerMini"
    />

    <q-page-container>
      <router-view />
    </q-page-container>
  </q-layout>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useRouter } from 'vue-router'
import AppSidebar from '@/components/quasar/AppSidebar.vue'
import AppTopbar from '@/components/quasar/AppTopbar.vue'
import { getUserRole, logout } from '@/services/api.js'
import { menus, roleLabels } from '@/services/navigation.js'

const leftDrawerOpen = ref(false)
const leftDrawerMini = ref(false)
const leaving = ref(false)
const router = useRouter()
const role = computed(() => getUserRole() || 'cliente')
const menuItems = computed(() => menus[role.value] || [])
const areaLabel = computed(() => roleLabels[role.value] || 'Sistema Interno')

function toggleLeftDrawer() {
  leftDrawerOpen.value = !leftDrawerOpen.value
}

async function logoutUser() {
  leaving.value = true
  try {
    await logout()
  } finally {
    leaving.value = false
    router.push('/login')
  }
}
</script>
