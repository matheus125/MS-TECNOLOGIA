<template>
  <q-page padding class="dashboard-page">
    <div class="page-shell">
      <div class="row items-center justify-between q-col-gutter-md q-mb-lg">
        <div>
          <div class="text-overline text-primary">MS Tecnologia</div>
          <h1 class="text-h4 text-weight-bold q-my-xs">Dashboard</h1>
          <p class="text-grey-7 q-ma-none"
            >Painel inicial da área administrativa.</p
          >
        </div>
        <q-btn
          outline
          color="primary"
          icon="refresh"
          label="Atualizar"
          :loading="loading"
          @click="loadData"
        />
      </div>

      <q-banner v-if="errorMessage" rounded class="bg-red-1 text-red-9 q-mb-md">
        {{ errorMessage }}
      </q-banner>

      <div class="row q-col-gutter-md">
        <div class="col-12 col-md-8">
          <q-card flat bordered>
            <q-card-section>
              <div class="text-h6">Bem-vindo</div>
              <p class="text-grey-7 q-mb-none">
                {{ user?.name || 'Usuário' }}, seu acesso administrativo está
                ativo.
              </p>
            </q-card-section>
            <q-separator />
            <q-card-section class="row q-col-gutter-md">
              <div class="col-12 col-sm-4">
                <q-item>
                  <q-item-section avatar>
                    <q-icon color="primary" name="verified_user" />
                  </q-item-section>
                  <q-item-section>
                    <q-item-label>Status</q-item-label>
                    <q-item-label caption>{{
                      summary.status || 'online'
                    }}</q-item-label>
                  </q-item-section>
                </q-item>
              </div>
              <div class="col-12 col-sm-4">
                <q-item>
                  <q-item-section avatar>
                    <q-icon color="primary" name="notifications" />
                  </q-item-section>
                  <q-item-section>
                    <q-item-label>Notificações</q-item-label>
                    <q-item-label caption>{{
                      summary.notifications ?? 0
                    }}</q-item-label>
                  </q-item-section>
                </q-item>
              </div>
              <div class="col-12 col-sm-4">
                <q-item>
                  <q-item-section avatar>
                    <q-icon color="primary" name="api" />
                  </q-item-section>
                  <q-item-section>
                    <q-item-label>API</q-item-label>
                    <q-item-label caption>Laravel Sanctum</q-item-label>
                  </q-item-section>
                </q-item>
              </div>
            </q-card-section>
          </q-card>
        </div>

        <div class="col-12 col-md-4">
          <q-card flat bordered>
            <q-card-section>
              <div class="text-h6">Usuário logado</div>
            </q-card-section>
            <q-list separator>
              <q-item>
                <q-item-section>
                  <q-item-label>Nome</q-item-label>
                  <q-item-label caption>{{ user?.name || '-' }}</q-item-label>
                </q-item-section>
              </q-item>
              <q-item>
                <q-item-section>
                  <q-item-label>Email</q-item-label>
                  <q-item-label caption>{{ user?.email || '-' }}</q-item-label>
                </q-item-section>
              </q-item>
            </q-list>
          </q-card>
        </div>
      </div>
    </div>
  </q-page>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { clearToken, dashboard } from '@/services/api.js'

const router = useRouter()
const loading = ref(false)
const errorMessage = ref('')
const user = ref(null)
const summary = ref({})

async function loadData() {
  loading.value = true
  errorMessage.value = ''

  try {
    const response = await dashboard()
    user.value = response.data.user
    summary.value = response.data.summary || {}
  } catch (error) {
    if (error.status === 401) {
      clearToken()
      router.push('/login')
      return
    }

    errorMessage.value =
      error.message || 'Não foi possível carregar o dashboard.'
  } finally {
    loading.value = false
  }
}

onMounted(loadData)
</script>
