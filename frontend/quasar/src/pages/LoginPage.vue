<template>
  <q-page class="login-page row items-center justify-center">
    <AuthCard>
      <q-form class="q-gutter-md" @submit="submit">
        <q-card-section class="q-gutter-md">
          <q-input
            v-model.trim="form.email"
            outlined
            type="email"
            label="Email"
            autocomplete="email"
            :rules="emailRules"
            lazy-rules
          >
            <template #prepend>
              <q-icon name="mail" />
            </template>
          </q-input>

          <q-input
            v-model="form.password"
            outlined
            :type="showPassword ? 'text' : 'password'"
            label="Senha"
            autocomplete="current-password"
            :rules="passwordRules"
            lazy-rules
          >
            <template #prepend>
              <q-icon name="lock" />
            </template>
            <template #append>
              <q-btn
                flat
                round
                dense
                :icon="showPassword ? 'visibility_off' : 'visibility'"
                @click="showPassword = !showPassword"
              />
            </template>
          </q-input>

          <q-banner v-if="errorMessage" rounded class="bg-red-1 text-red-9">
            {{ errorMessage }}
          </q-banner>
        </q-card-section>

        <q-card-actions vertical class="q-pa-md q-pt-none">
          <q-btn
            unelevated
            color="primary"
            size="lg"
            type="submit"
            label="Entrar"
            :loading="loading"
          />
        </q-card-actions>
      </q-form>
    </AuthCard>
  </q-page>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AuthCard from '@/components/quasar/AuthCard.vue'
import { login } from '@/services/api.js'
import { roleHome } from '@/services/navigation.js'

const router = useRouter()
const route = useRoute()
const loading = ref(false)
const showPassword = ref(false)
const errorMessage = ref('')
const form = reactive({
  email: '',
  password: ''
})

const emailRules = [
  value => Boolean(value) || 'Informe o email.',
  value => /.+@.+\..+/.test(value) || 'Informe um email válido.'
]
const passwordRules = [value => Boolean(value) || 'Informe a senha.']

async function submit() {
  errorMessage.value = ''
  loading.value = true

  try {
    const response = await login({
      email: form.email,
      password: form.password
    })

    router.push(
      route.query.redirect || roleHome[response.user.role] || '/dashboard'
    )
  } catch (error) {
    if (error.status === 423) {
      errorMessage.value =
        'Usuário bloqueado temporariamente por excesso de tentativas.'
    } else if (error.status === 401) {
      errorMessage.value = 'Email ou senha inválidos.'
    } else {
      errorMessage.value = error.message || 'Não foi possível realizar o login.'
    }
  } finally {
    loading.value = false
  }
}
</script>
