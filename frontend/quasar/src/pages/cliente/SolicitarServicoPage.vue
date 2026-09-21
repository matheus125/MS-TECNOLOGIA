<template>
  <AreaPage
    area="Área do Cliente"
    title="Solicitar Novo Serviço"
    description="Envie uma solicitação comercial para a equipe da MS."
  >
    <q-form class="q-gutter-md" @submit="submit">
      <q-input
        v-model="form.interest"
        outlined
        label="Serviço desejado"
        :rules="[v => !!v || 'Informe o serviço desejado.']"
      />
      <q-input
        v-model="form.message"
        outlined
        type="textarea"
        label="Descreva a necessidade"
        :rules="[v => !!v || 'Descreva a necessidade.']"
      />
      <q-btn
        unelevated
        color="primary"
        label="Enviar solicitação"
        type="submit"
        :loading="loading"
      />
    </q-form>
  </AreaPage>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { useQuasar } from 'quasar'
import AreaPage from '@/components/AreaPage.vue'
import { getStoredUser, publicQuoteRequest } from '@/services/api.js'

const $q = useQuasar()
const loading = ref(false)
const user = getStoredUser()
const form = reactive({
  name: user?.name || 'Cliente',
  email: user?.email || '',
  source: 'portal_cliente',
  interest: '',
  message: '',
  status: 'new'
})

async function submit() {
  loading.value = true
  try {
    await publicQuoteRequest(form)
    form.interest = ''
    form.message = ''
    $q.notify({ type: 'positive', message: 'Solicitação enviada.' })
  } catch (error) {
    $q.notify({ type: 'negative', message: error.message })
  } finally {
    loading.value = false
  }
}
</script>
