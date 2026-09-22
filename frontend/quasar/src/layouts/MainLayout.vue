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
import { computed, ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import AppSidebar from '@/components/quasar/AppSidebar.vue'
import AppTopbar from '@/components/quasar/AppTopbar.vue'
import {
  getUserRole,
  logout,
  getStoredUser,
  request,
  setUser
} from '@/services/api.js'
import { menus, roleLabels } from '@/services/navigation.js'

const leftDrawerOpen = ref(false)
const leftDrawerMini = ref(false)
const leaving = ref(false)
const router = useRouter()
const role = computed(() => getUserRole() || 'cliente')
const currentUser = ref(getStoredUser())
const menuItems = computed(() =>
  (menus[role.value] || []).filter(
    item =>
      !item.permission ||
      currentUser.value?.permissions?.includes(item.permission)
  )
)
onMounted(async () => {
  try {
    const response = await request('/auth/me')
    currentUser.value = response.user
    setUser(response.user)
  } catch {
    /* API errors are handled by the current page. */
  }
})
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
