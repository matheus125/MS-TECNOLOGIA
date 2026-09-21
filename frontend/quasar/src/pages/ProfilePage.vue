<template>
  <AreaPage
    area="Minha conta"
    title="Meu Perfil"
    description="Dados do usuário autenticado e troca de senha."
  >
    <div class="row q-col-gutter-lg">
      <div class="col-12 col-md-6">
        <q-form class="settings-panel" @submit="saveProfile">
          <q-input v-model="profile.name" outlined label="Nome" />
          <q-input v-model="profile.email" outlined readonly label="Email" />
          <q-input v-model="profile.role" outlined readonly label="Perfil" />
          <q-input v-model="profile.status" outlined readonly label="Status" />
          <q-input
            v-model="profile.last_login_at"
            outlined
            readonly
            label="Último login"
          />
          <q-input
            v-model="profile.created_at"
            outlined
            readonly
            label="Criado em"
          />
          <q-btn
            unelevated
            color="primary"
            icon="save"
            label="Salvar perfil"
            type="submit"
            :loading="savingProfile"
          />
        </q-form>
      </div>

      <div class="col-12 col-md-6">
        <q-form class="settings-panel" @submit="savePassword">
          <q-input
            v-model="password.current_password"
            outlined
            type="password"
            label="Senha atual"
          />
          <q-input
            v-model="password.new_password"
            outlined
            type="password"
            label="Nova senha"
          />
          <q-input
            v-model="password.new_password_confirmation"
            outlined
            type="password"
            label="Confirmar nova senha"
          />
          <q-btn
            unelevated
            color="primary"
            icon="lock_reset"
            label="Alterar senha"
            type="submit"
            :loading="savingPassword"
          />
        </q-form>
      </div>
    </div>
  </AreaPage>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue'
import { useQuasar } from 'quasar'
import AreaPage from '@/components/AreaPage.vue'
import {
  changePassword,
  getProfile,
  setUser,
  updateProfile
} from '@/services/api.js'

const $q = useQuasar()
const savingProfile = ref(false)
const savingPassword = ref(false)
const profile = reactive({})
const password = reactive({
  current_password: '',
  new_password: '',
  new_password_confirmation: ''
})

onMounted(loadProfile)

async function loadProfile() {
  const response = await getProfile()
  Object.assign(profile, response.data || {})
}

async function saveProfile() {
  savingProfile.value = true
  try {
    const response = await updateProfile({ name: profile.name })
    Object.assign(profile, response.data || {})
    setUser(response.data)
    $q.notify({ type: 'positive', message: 'Perfil atualizado.' })
  } catch (error) {
    $q.notify({ type: 'negative', message: error.message })
  } finally {
    savingProfile.value = false
  }
}

async function savePassword() {
  savingPassword.value = true
  try {
    await changePassword(password)
    Object.assign(password, {
      current_password: '',
      new_password: '',
      new_password_confirmation: ''
    })
    $q.notify({ type: 'positive', message: 'Senha alterada.' })
  } catch (error) {
    $q.notify({ type: 'negative', message: error.message })
  } finally {
    savingPassword.value = false
  }
}
</script>
